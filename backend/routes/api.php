<?php

use Illuminate\Support\Facades\Route;


Route::apiResource('users', App\Http\Controllers\Api\UserController::class);

Route::apiResource('event-gate-staffs', App\Http\Controllers\Api\EventGateStaffController::class);

Route::apiResource('orders', App\Http\Controllers\Api\OrderController::class);

Route::apiResource('order-items', App\Http\Controllers\Api\OrderItemController::class);

Route::apiResource('payments', App\Http\Controllers\Api\PaymentController::class);

Route::apiResource('audit-logs', App\Http\Controllers\Api\AuditLogController::class);

Route::apiResource('ticket-scan-logs', App\Http\Controllers\Api\TicketScanLogController::class);
