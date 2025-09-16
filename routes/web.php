<?php

use Illuminate\Support\Facades\Route;

//Route::get('/layouts', function () {
//return view('layouts.app');
//});

Route::view('/', 'home')->name('home');
Route::view('/product', 'product')->name('product');
Route::view('/AboutMe', 'AboutMe')->name('AboutMe');
Route::view('/Contact', 'Contact')->name('Contact');
