<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'order_create')->name('order.create');
Route::view('/orders', 'order_list')->name('order.list');
Route::view('/payment', 'payment_simulate')->name('payment.simulate');
Route::view('/refund', 'refund')->name('refund');
