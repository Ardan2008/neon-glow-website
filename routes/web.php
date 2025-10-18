<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/fitur', function () {
    return view('fitur');
});
Route::get('/contact', function () {
    return view('contact');
});



