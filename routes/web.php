<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KioskController;
use Illuminate\Support\Facades\Route;

// Welcome/Splash Screen (shown first)
Route::get('/', [AuthController::class, 'showWelcome'])->name('welcome');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Kiosk Routes (Protected - requires authentication)
Route::middleware('auth')->group(function () {
    Route::get('/menu', [KioskController::class, 'index'])->name('kiosk.index');
    Route::post('/add-to-cart', [KioskController::class, 'addToCart'])->name('kiosk.add');
    Route::get('/get-cart', [KioskController::class, 'getCart'])->name('kiosk.getCart');
    Route::post('/update-cart', [KioskController::class, 'updateCart'])->name('kiosk.update');
    Route::post('/clear-cart', [KioskController::class, 'clearCart'])->name('kiosk.clear');
    Route::get('/checkout', [KioskController::class, 'checkout'])->name('kiosk.checkout');
    Route::post('/process-order', [KioskController::class, 'processOrder'])->name('kiosk.process');
    Route::get('/receipt', [KioskController::class, 'receipt'])->name('kiosk.receipt');
    Route::get('/new-order', [KioskController::class, 'newOrder'])->name('kiosk.new');
});

// Admin Routes (Protected - requires authentication)
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/search', [AdminController::class, 'search'])->name('admin.users.search');
    Route::post('/users', [AdminController::class, 'store'])->name('admin.users.store');
    Route::put('/users/{id}', [AdminController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{id}', [AdminController::class, 'destroy'])->name('admin.users.destroy');
});