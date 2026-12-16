<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\TBankService;

class TBankController extends Controller
{
    
    public function pay(Order $order, TBankService $tBankService)
    {
        // Т-Банк принимает сумму строго в копейках (например, 1400 руб = 140000)
        $amountInPennies = (int)($order->total * 100);

        // Формируем структуру по примеру Т-Банка
        $payload = [
            'OrderId'     => (string)$order->id,
            'Amount'      => $amountInPennies,
            'Description' => "Оплата заказа №{$order->id}",
            'Language'    => 'ru',
            // Ссылки возврата (замените на ваши роуты)
            'SuccessURL'  => 'SuccessURL', //route('payment.success'), 
            'FailURL'     => 'FailURL', //route('payment.fail'),
            // Ссылка, куда банк пришлет уведомление (для локалки используйте ngrok!)
            'NotificationURL' => url('/api/tbank/callback'), 
            
            // Данные для чека (54-ФЗ)
            'Receipt' => [
                'Email'    => auth()->user()->email ?? 'customer@test.ru',
                'Taxation' => 'usn_income', // ваша система налогообложения (osn, usn_income и др.)
                'Items'    => [
                    [
                        'Name'          => "Оплата заказа №{$order->id}",
                        'Price'         => $amountInPennies,
                        'Quantity'      => 1,
                        'Amount'        => $amountInPennies,
                        'PaymentMethod' => 'full_payment',
                        'PaymentObject' => 'commodity',
                        'Tax'           => 'none', // НДС (none, vat0, vat10, vat20)
                    ]
                ]
            ]
        ];

        // Отправляем запрос через наш сервис
        $result = $tBankService->initPayment($payload);

        return $result;     
    }


}
