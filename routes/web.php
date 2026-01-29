<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontend\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\userManagementController;
use App\Http\Controllers\Admin\priestManagementController;
use App\Http\Controllers\Admin\PriestInviteController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ChadhawaManagementController;
use App\Http\Controllers\Admin\PujaManagementController;
use App\Http\Controllers\Admin\ChadhavaProductController;
use App\Http\Controllers\frontend\FrontendController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\OrderManagementController;


// Admin panel Routes 

//Admin login routes 

Route::get('/admin',[AdminController::class,'admin'])->name('register.admin');
Route::post('/adminlogin',[AdminController::class,'login'])->name('register.adminlogin');
Route::get('/adminDash',[AdminController::class,'adminDash'])
    ->name('register.dash')
    ->middleware('admin.auth');

Route::post('/adminlogout',[AdminController::class,'logout'])->name('register.logout');

//Dashboard Routes

//User Management Routes

Route::get('/usermanage',[userManagementController::class,'userManage'])->name('user.manage');
Route::get('delete-user/{id}',[userManagementController::class,'userDelete'])->name('user.delete');

//Priest Management Routes

Route::get('/priestmanage',[priestManagementController::class,'priestManage'])->name('priest.manage');
Route::get('/addpriest',[priestManagementController::class,'addPriest'])->name('priest.add');
Route::post('/storepriest',[priestManagementController::class,'store'])->name('priest.store');
Route::get('/delete-priest/{id}',[priestManagementController::class,'priestDelete'])->name('priest.delete');
Route::get('/edit-priest/{id}',[priestManagementController::class,'editPriest'])->name('priest.edit');      
Route::post('/update-priest/{id}',[priestManagementController::class,'updatePriest'])->name('priest.update');


//Priest Invite Routes 

Route::get('/priestinvite',[PriestInviteController::class,'priestInvite'])->name('priest.invite');
Route::post('/priestinvite-store',[PriestInviteController::class,'store'])->name('priestinvite.store');

Route::get('/payment',[PaymentController::class,'payment'])->name('payment.manage');

// puja management routes 



Route::get('/addpuja',[PujaManagementController::class,'addPuja'])->name('puja.add');
Route::post('/storepuja',[PujaManagementController::class,'store'])->name('puja.store');
Route::get('/pujamanage',[PujaManagementController::class,'pujaManage'])->name('puja.manage');
Route::get('/pujashow/{id}', [PujaManagementController::class, 'show'])->name('puja.show');
Route::get('/deletepuja/{id}',[PujaManagementController::class,'delete'])->name('puja.delete');
Route::get('/editpuja/{id}',[PujaManagementController::class,'edit'])->name('puja.edit');
Route::post('/updatepuja/{id}',[PujaManagementController::class,'update'])->name('puja.update');



// chadhawa managaement routes 
Route::get('/chadhawamanage',[ChadhawaManagementController::class,'chadhawaManage'])->name('chadhawa.manage');
Route::get('/addchadhawa',[ChadhawaManagementController::class,'addChadhawa'])->name('chadhawa.add');
Route::post('/chadhawa-store',[ChadhawaManagementController::class,'store'])->name('chadhawa.store');
Route::get('/deletechadhava/{id}',[ChadhawaManagementController::class,'delete'])->name('chadhawa.delete');
Route::get('/editchadhava/{id}',[ChadhawaManagementController::class,'edit'])->name('chadhawa.edit');
Route::post('/updatechadhava/{id}',[ChadhawaManagementController::class,'update'])->name('chadhawa.update');

// Chadhava Product Routes 

Route::get('/productmanage',[ChadhavaProductController::class,'productManage'])->name('product.manage');
Route::get('/addproduct',[ChadhavaProductController::class,'product'])->name('product.add');
Route::post('/product-store',[ChadhavaProductController::class,'store'])->name('product.store');
Route::get('/deleteproduct/{id}',[ChadhavaProductController::class,'delete'])->name('product.delete');
Route::get('/editproduct/{id}',[ChadhavaProductController::class,'edit'])->name('product.edit');
Route::post('/updateproduct/{id}',[ChadhavaProductController::class,'update'])->name('product.update');

// Order  management routes 
Route::get('/ordermanage',[OrderManagementController::class,'orderManage'])->name('orders.manage');
 Route::get('/orders/{id}', [OrderManagementController::class, 'orderShow'])->name('orders.show');
    Route::post('/orders/{id}/status', [OrderManagementController::class, 'updateStatus'])->name('orders.status');


//Frontend user Routes

Route::get('/userregister',[UserController::class,'user'])->name('user.register');
Route::post('/userstore',[UserController::class,'store'])->name('user.store');
Route::get('/login',[UserController::class,'userLogin'])->name('login');
Route::post('/login-store',[UserController::class,'login'])->name('login.store');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');



// Index Page Route 
Route::get('/', [FrontendController::class, 'index']);
Route::get('/puja', [FrontendController::class, 'puja']);
Route::get('/chadhava', [FrontendController::class, 'chadhava']);
Route::get('/question', [FrontendController::class, 'question']);
Route::get('/temple', [FrontendController::class, 'temple']);
Route::get('/panchang', [FrontendController::class, 'panchang']);
Route::get('/contact', [FrontendController::class, 'contact']);
Route::get('/remedypuja/{id}', [FrontendController::class, 'remedyPuja'])->name('remedy.puja');
Route::get('/offering/{id}', [FrontendController::class, 'chadhavaOffering'])->name('chadhava.offering');

//Add to cart Routes 

Route::post('/add-to-cart', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/list', [CartController::class, 'list']);

Route::post('/cart/update', [CartController::class, 'updateQty']); // ➕➖
Route::post('/cart/remove', [CartController::class, 'remove']);   // ❌
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout')
    ->middleware('auth:register');

Route::post('/place-order', [CartController::class, 'placeOrder'])->name('place.order')
    ->middleware('auth:register');

Route::get('/order-success', function () {
    return view('Frontend.order_success');
})->name('order.success');
Route::get('/pay/{order}', [CartController::class, 'razorpayPay'])->name('razorpay.pay');

Route::get('/payment-success', function (Request $request) {
    $order = Order::findOrFail($request->order);
    $order->update(['status' => 'paid']);

    session()->forget('cart');
    return redirect()->route('order.success');
});

