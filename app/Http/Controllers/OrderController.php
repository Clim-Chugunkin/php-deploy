<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Type;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use App\Notifications\OrderCreateNotification;
use Illuminate\Support\Facades\Notification;
use App\Services\TBankService;
use Illuminate\Validation\Rule;
use App\OrderStatus;




class OrderController extends Controller
{
    //
    public function checkout(){

        if (auth()->check()) {
            $cart = Cart::where('user_id', auth()->id())->first();
        } else {
            $cart = Cart::where('session_id', session()->getId())->first();
        }
        return view('order-check',compact('cart'));
    }

    public function confirm(Request $request, TBankService $tBankService){
        $validationRules = [ 'name' =>'required|string|max:255',
                             'phone' => 'required|string|max:255',
                             'email' => 'required|string|max:255',
                             'payment_method' => 'required|in:online,cash',
                             'comment' => 'max:255',
                             'address' => 'required|max:255'

        ];

        $validated = $request->validate($validationRules);
        
        // берем корзину
        if (auth()->check()) {
            $cart = Cart::where('user_id', auth()->id())->first();
            
        } else {
            $cart = Cart::where('session_id', session()->getId())->first();
        }
        //если корзина пуста
        if (!$cart || $cart->items->isEmpty()) {
            return; //redirect()->route('cart.index')->with('error', 'Ваша корзина пуста');
        }

        $validated['user_id'] = auth()->id();
        $validated['total'] = $cart->getTotalPrice();
        
        //открываем транзакцию для безопаности
        try{
            $order = DB::transaction(function() use ($validated, $cart){
                $order = Order::create($validated);
    
                //перезаписываем из корзины в заказ
                foreach ($cart->items as $item){
                    $order->items()->create([
                        'watch_id' => $item->watch_id,
                        'price' => $item->watch->price
                    ]);
                } 
                //удаляем все из корзины
                $cart->delete();
                return $order;
            });

            //если оплата картой то формируем запрос к банку
            if($validated['payment_method'] === 'online'){
                return $this->pay($order,$tBankService);
            }
            
            Notification::route('mail', $order->email)
                    ->notify(new OrderCreateNotification($order));
            return redirect()->route('home');
        }catch (Throwable $e) {
            return redirect()->back()
            ->withInput() // Сохраняет введенные пользователем данные в инпутах, чтобы не писать заново
            ->with('error', 'Произошла непредвиденная ошибка при сохранении заказа. Пожалуйста, попробуйте позже.');
        }
    }

    public function getAllOrders(){
        $orders = Order::orderBy('created_at','desc')->get();
        return view('admin.orders',compact('orders'));
    }

    public function getOrderDetailed(Order $order){
        return view('admin.order-detailed', compact('order'));
    }

    public function userOrders(){
        $types = Type::all();
        if (auth()->check()) {
            $orders = Order::with('items.watch')
                            ->where('user_id', auth()->id())
                            ->orderBy('created_at','desc')
                            ->get();
            
        } else {
            return redirect()->route('home');
        }


        return view('orders', compact('orders','types'));

    }

    public function getDetailedOrder(Order $order){
        if (auth()->check()){
            if (auth()->id() == $order->user_id){
                $types = Type::all();
                return view('order-detailed', compact('order','types'));
            }
        }else{
            return redirect()->route('login');
        }

        
    }

 
    public function pay(Order $order, TBankService $tBankService)
    {
        $order->load('items.watch');

        $receiptItems = [];
    
        foreach ($order->items as $item) {
            // Используем round(), чтобы не потерять копейку из-за float
            $priceInKopecks = (int) round(($item->price ?? $item->watch->price) * 100);
            $quantity = $item->quantity ?? 1;
    
            $receiptItems[] = [
                'Name'          => mb_substr($item->watch->model, 0, 128),
                'Price'         => $priceInKopecks,
                'Quantity'      => $quantity,
                'Amount'        => $priceInKopecks * $quantity,
                'Tax'           => 'none',
                'PaymentMethod' => 'full_prepayment',
                'PaymentObject' => 'commodity',
            ];
        }
    
        $amountInPennies = (int) round($order->total * 100);
    
        $payload = [
            'OrderId'         => (string) $order->id,
            'Amount'          => $amountInPennies,
            'Description'     => "Оплата заказа №{$order->id}",
            'Language'        => 'ru',
            'SuccessURL'      => route('order.paid',$order->id),
            'FailURL'         => 'fail url',
            'NotificationURL' => route('tbank.callback'),
            'Receipt'         => [
                'Email'    => auth()->user()->email ?? 'customer@test.ru',
                'Taxation' => 'usn_income',
                'Items'    => $receiptItems,
            ],
        ];
    
        $response =  $tBankService->initPayment($payload);  
        //return $response;
        if ($response['success'] == true){
            return redirect()->away($response['payment_url']);
        }

        return ['error' => $result['message']];
    }

    public function handle(Request $request, TBankService $tBankService){
        $data = $request->all();
        
        $order = Order::find($data['orderId']);
        if (!$order){
            return response('OK',200);
        }

        if (($data['Status'] ?? '') === 'CONFIRMED') {
            // Если заказ еще не отмечен как оплаченный — обновляем статус
            if ($order->payment_status !== 'paid') {
                //$order->update(['payment_status' => 'paid']);
            }
        }
        return response('OK', 200);
    }

    public function paid(Order $order){

        //если оплачено отправляем к заказам
        if ($order->payment_status === 'paid'){
            return redirect()->route('user.orders');
        }
        //если нет то на страницу ожидания
        return view('pending',compact('order'));
    }

    public function getOrderStatus(Order $order){
        return response()->json([
            'payment_status' => $order->payment_status,
        ]);
    }

    public function changeStatus(Request $request, Order $order){
        $data = $request->validate([
            // Проверяем, что пришло именно одно из допустимых значений Enum
            'status' => ['required', Rule::enum(OrderStatus::class)],
        ]);
    
        // Передаем в update() именно МАССИВ $data (в нем уже лежит ['status' => '...'])
        $order->update($data);
        return  back()->with('success', 'Статус заказа успешно обновлен!');
    }
}
