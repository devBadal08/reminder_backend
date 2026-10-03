<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReminderController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/reminders', [ReminderController::class, 'store']);
    Route::get('/reminders', [ReminderController::class, 'index']);

    // PUT THIS FIRST
    Route::get('/reminders/alarm/{alarmId}', [ReminderController::class, 'findByAlarm']);

    Route::get('/reminders/{id}', [ReminderController::class, 'show']);
    Route::put('/reminders/{id}', [ReminderController::class, 'update']);
    Route::delete('/reminders/{id}', [ReminderController::class, 'destroy']);
});

Route::middleware('auth:sanctum')->delete(
    '/account',
    [AuthController::class, 'deleteAccount']
);