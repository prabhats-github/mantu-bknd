<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frontend.index');
});

Route::get('/about', function () {
    return view('frontend.about');
});

Route::get('/contact', function () {
    return view('frontend.contact');
});

Route::get('/cart', function () {
    return view('frontend.cart');
});

Route::get('/checkout', function () {
    return view('frontend.checkout');
});

// Route::get('/register', function () {
//     return view('frontend.register');
// });

// Route::get('/login', function () {
//     return view('frontend.login');
// });

Route::get('/faq', function () {
    return view('frontend.faq');
});

Route::get('/product-details', function () {
    return view('frontend.product-details');
});

Route::get('/wishlist', function () {
    return view('frontend.wishlist');
});