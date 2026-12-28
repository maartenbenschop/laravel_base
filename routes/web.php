<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\EmailTwoFactorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Standard Breeze Auth Routes
require __DIR__.'/auth.php';

// Custom 2FA routes (must be outside verify_2fa to avoid infinite loops)
Route::middleware('auth')->group(function () {
    Route::get('/verify-2fa', [EmailTwoFactorController::class, 'show'])->name('2fa.verify');
    Route::post('/verify-2fa', [EmailTwoFactorController::class, 'verify'])->name('2fa.verify.post');
    Route::post('/verify-2fa/resend', [EmailTwoFactorController::class, 'resend'])->name('2fa.resend');
});

// Protected routes
Route::middleware(['auth', 'verify_2fa'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('users', App\Http\Controllers\UserController::class)->names('admin.users');
});
