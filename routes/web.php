<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\TBankController;


Route::get('/', [MyController::class, 'home'])->name('home');

Route::get('/Tbank', [TBankController::class, 'getData'])->name('tbank');

Route::get('/watches/sorted/types/{type:slug}', [MyController::class, 'getWatchesByType'])->name('watch.sorted');

Route::get('/order/{order}/pay', [OrderController::class, 'pay'])->name('order.pay');

//success url
Route::get('/order/{order}/paid', [OrderController::class,'paid'])->name('order.paid');

Route::get('orders/status/{order}',[OrderController::class, 'getOrderStatus'])->name('order.status');

Route::patch('orders/status/change/{order}',[OrderController::class, 'changeStatus'])->name('status.change');



Route::get('/users', [MyController::class, 'getAllUsers']);
//профиль
Route::get('/user', [MyController::class, 'getUser'])->middleware('auth')->name('user');


Route::get('/watches/{id}', [MyController::class, 'getWatchById'])->name('watch.details');

Route::get('/curt', [MyController::class, 'getCurt'])->name('curt');

Route::delete('/curt/remove/{id}', [MyController::class, 'curtRemove'])->name('cart.remove');

Route::get('cart/count', [MyController::class, 'getCartItems'])->name('api.cart.count');
Route::post('cart/add', [MyController::class, 'addToCurt'])->name('api.cart.add');

//маршрут для ввода данных заказа
Route::get('orders/checkout', [OrderController::class, 'checkout'])->name('order.checkout');
//маршрут для оформления заказа
Route::post('orders/confirm', [OrderController::class, 'confirm'])->name('order.confirm');

Route::get('orders/', [OrderController::class, 'userOrders'])->name('user.orders');
Route::get('orders/{order}',[OrderController::class, 'getDetailedOrder'])->name('order.detailed');
//марщруты футера
Route::get('/delivery',[InfoController::class,'delivery'])->name('delivery');
Route::get('/warranty',[InfoController::class,'warranty'])->name('warranty');
Route::get('/contacts',[InfoController::class,'contacts'])->name('contacts');
Route::get('/offer',[InfoController::class,'offer'])->name('offer');

Route::get('/pdh',[InfoController::class,'pdh'])->name('pdh');//politic of  data handling






// Маршруты для гостей (доступны, если не вошел)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Маршрут для выхода (доступен только вошедшим)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');




//маршруты только для админа
Route::middleware(['auth','admin'])->prefix('admin')->group(function(){

        //маршрут для админ панели
    Route::get('/', [CatalogController::class, 'mainAdminPage'])->name('mainAdminPage');
    

    //добавление товара
    Route::get('/add', [CatalogController::class, 'createForm'])->name('createForm');

    //изменение товара
    Route::get('/change/{watch}', [CatalogController::class, 'change'])->name('watches.change');


    //маршрут для сохранения товара
    Route::post('/', [CatalogController::class, 'addWatch'])->name('addWatch');

    Route::put('/change/{watch}', [CatalogController::class, 'addWatch'])->name('watches.update');

    Route::delete('/destroy/{watch}', [CatalogController::class, 'destroy'])->name('watches.destroy');

    //маршрут список категории
    Route::get('/types',[CatalogController::class, 'getAllTypes'])->name('getAllTypes');

    Route::get('/types/change/{type}', [CatalogController::class, 'changeType'])->name('types.change');

    Route::delete('/types/destroy/{type}', [CatalogController::class, 'destroyType'])->name('types.destroy');

    Route::put('/types/change/{type}', [CatalogController::class, 'addType'])->name('types.update');




    //маршрут для добавления категории
    Route::get('/add_type', [CatalogController::class, 'createFormType'])->name('createFormType');

    Route::post('/add_type', [CatalogController::class, 'addType'])->name('addType');

    //маршрут для добавления в избранное
    Route::post('/add/popular', [CatalogController::class, 'toggleFeatured'])->name('addToPop');

    Route::get('/orders',[OrderController::class, 'getAllOrders'])->name('admin.orders');
    
    Route::get('/orders/{order}',[OrderController::class, 'getOrderDetailed'])->name('admin.order.detailed');


});

