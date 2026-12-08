<?php

use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\EventGateStaffController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderItemController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\TicketScanLogController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::apiResource('users', UserController::class);
    Route::apiResource('roles', RoleController::class);

    Route::apiResource('event-gate-staffs', EventGateStaffController::class);

    Route::apiResource('orders', OrderController::class);

    Route::apiResource('order-items', OrderItemController::class);

    Route::apiResource('payments', PaymentController::class);

    Route::apiResource('audit-logs', AuditLogController::class);

    Route::apiResource('ticket-scan-logs', TicketScanLogController::class);
});

// /***
//  * Website
//  */
// Route::get('/', function(){
//     return dd('Home Page');
// });

// Route::get('/about', function(){
//     return dd('About VibeCheck');
// });

// Route::get('/FAQ', function(){
//     return dd('Frequently Asked Questions');
// });

// Route::get('/contactus', function(){
//     return dd('Contact our call center for inquiries');
// });

// Route::get('/matches', function(){
//     return dd('Al Ahly FC VS Zamalek SC');
// });

// Route::get('/events', function(){
//     return dd('Taha Desouky standup, Omar Khairat Concert');
// });

// Route::get('/events/{event}', function(){
//     return dd('Taha Desouky standup');
// });

// Route::post('/events/{event}', function(){
//     return dd('Taha Desouky standup');
// });

// Route::get('/cart', function(){
//     return dd('Proceed to the checkout');
// });

// Route::get('/cart', function(){
//     return dd('Proceed to the checkout');
// });