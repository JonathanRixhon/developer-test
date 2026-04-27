<?php

use App\Http\Controllers\Authentification\LoginController;
use App\Http\Controllers\Authentification\LogoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Orders\StoreController as StoreOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Auth
Route::post('/login', LoginController::class)->name('login');
Route::post('/logout', LogoutController::class)->name('logout');

// Orders
Route::post('/orders/store', StoreOrderController::class)->name('order');
