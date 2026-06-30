<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AvailabilityController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/availabilities/slots', [AvailabilityController::class, 'slots']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/users',       [UserController::class, 'index']);
    Route::get('/users/{id}',  [UserController::class, 'show']);
    Route::put('/users/{id}',  [UserController::class, 'update']);

    Route::middleware('role:admin')->group(function () {
        Route::post('/users',          [UserController::class, 'store']);
        Route::delete('/users/{id}',   [UserController::class, 'destroy']);
    });

    Route::get('/availabilities', [AvailabilityController::class, 'index']);

    Route::middleware('role:admin')->group(function () {
        Route::post('/availabilities',          [AvailabilityController::class, 'store']);
        Route::put('/availabilities/{id}',      [AvailabilityController::class, 'update']);
        Route::delete('/availabilities/{id}',   [AvailabilityController::class, 'destroy']);
    });

    Route::get('/appointments',          [AppointmentController::class, 'index']);
    Route::post('/appointments',         [AppointmentController::class, 'store']);
    Route::delete('/appointments/{id}',  [AppointmentController::class, 'destroy']);
});
