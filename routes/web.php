<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route ::get('/about', function (){
    return view('pages.about');
})->name('about');

Route ::get('/contact', function (){
    return view('pages.contact');
})->name('contact');

Route ::get('/home', function (){
    return view('pages.home');
})->name('home');


