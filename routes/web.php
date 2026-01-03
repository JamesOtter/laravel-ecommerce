<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Models\Cart;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('catalogue.index');
});

//Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('loginForm');
Route::post('/login', [LoginController::class, 'login'])
->name('login');

Route::get('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('registerForm');
Route::post('/register', [RegisterController::class, 'register'])
    ->name('register');

//Product
Route::get('/catalogue', [ProductController::class, 'index'])
    ->name('catalogue.index');

Route::middleware('auth')->group(function () {
//Cart
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');
    Route::post('/cart/store/{product}', [CartController::class, 'store'])
        ->name('cart.store');
    Route::post('/cart/{item}/increase', [CartController::class, 'increase'])
        ->name('cart.increase');
    Route::post('/cart/{item}/decrease', [CartController::class, 'decrease'])
        ->name('cart.decrease');
    Route::delete('/cart/{item}', [CartController::class, 'destroy'])
        ->name('cart.destroy');
    Route::get('/cart/list', [CartController::class, 'list']);

//Order
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');
    Route::post('/order', [OrderController::class, 'store'])
        ->name('order.store');
    Route::patch('/order/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('order.updateStatus');
});

