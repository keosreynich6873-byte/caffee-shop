<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// ទំព័រអតិថិជន
Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::post('/checkout', [ShopController::class, 'checkout'])->name('shop.checkout');

// Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ផ្នែកគ្រប់គ្រងសម្រាប់ Admin
Route::get('/orders', [ShopController::class, 'orders'])->name('shop.orders');
Route::patch('/orders/{order}/status', [ShopController::class, 'updateOrderStatus'])->name('shop.orders.status');

Route::get('/products', [ShopController::class, 'products'])->name('shop.products');
Route::post('/products', [ShopController::class, 'storeProduct'])->name('shop.products.store');
Route::put('/products/{product}', [ShopController::class, 'updateProduct'])->name('shop.products.update');
Route::delete('/products/{product}', [ShopController::class, 'destroyProduct'])->name('shop.products.destroy');