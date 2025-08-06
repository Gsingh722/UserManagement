<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::post('/users', [UserController::class, 'store']);
// Route::get('/users-by-role', [UserController::class, 'index']);

