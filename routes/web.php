<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', function () {
    return view('welcome'); // Membuka resources/views/welcome.blade.php
});

Route::get('/login', function () {
    return view('login');   // Membuka resources/views/login.blade.php
});

Route::get('/cart', function () {
    return view('cart');    // Membuka resources/views/cart.blade.php
});

Route::get('/store', function () {
    return view('store');    // Membuka resources/views/store.blade.php
});

Route::view('/cart', 'cart');
Route::view('/profile', 'profile');