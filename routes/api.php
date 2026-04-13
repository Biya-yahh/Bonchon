<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public routes (if any - typically registration might be public)
// Route::post('/register', [UserController::class, 'store']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Basic CRUD
    Route::apiResource('users', UserController::class);
    
    // Profile management
    Route::get('/profile', [UserController::class, 'profile']);
    Route::put('/profile', [UserController::class, 'updateProfile']);
    
    // Search and filtering
    Route::get('/users/search', [UserController::class, 'search']);
    Route::get('/users/all/filter', [UserController::class, 'getAllUsers']);
});