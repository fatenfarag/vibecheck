<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


/****
 * Admin
 */
Route::name('admin.')->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return 'Admin Dashboard';
    })->name('dashboard');

    Route::get('/users', function (Request $request) {
        return 'Manage Users';
    })->name('users');
})->middleware('auth:sanctum');


/***
 * Website
 */
Route::get('/', function(){
    return dd('Home Page');
});

Route::get('/about', function(){
    return dd('About VibeCheck');
});

Route::get('/FAQ', function(){
    return dd('Frequently Asked Questions');
});

Route::get('/contactus', function(){
    return dd('Contact our call center for inquiries');
});

Route::get('/matches', function(){
    return dd('Al Ahly FC VS Zamalek SC');
});

Route::get('/events', function(){
    return dd('Taha Desouky standup, Omar Khairat Concert');
});

Route::get('/events/{event}', function(){
    return dd('Taha Desouky standup');
});

Route::post('/events/{event}', function(){
    return dd('Taha Desouky standup');
});

Route::get('/cart', function(){
    return dd('Proceed to the checkout');
});

Route::get('/cart', function(){
    return dd('Proceed to the checkout');
});