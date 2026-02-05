<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

// ========== AUTHENTICATION ROUTES ==========

// Guest routes (accessible only when not logged in)
Route::middleware('guest')->group(function () {
    // Login routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    // Register routes
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Protected routes (accessible only when logged in)
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Document routes
    Route::prefix('documents')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->name('documents.index');
        Route::post('/upload', [DocumentController::class, 'upload'])->name('documents.upload');
        Route::put('/{id}', [DocumentController::class, 'update'])->name('documents.update');
        Route::delete('/{id}', [DocumentController::class, 'delete'])->name('documents.delete'); // Soft delete
        Route::delete('/{id}/permanent', [DocumentController::class, 'destroy'])->name('documents.destroy'); // Hard delete
        Route::post('/{id}/restore', [DocumentController::class, 'restore'])->name('documents.restore');
        Route::get('/trashed', [DocumentController::class, 'trashed'])->name('documents.trashed');
        Route::get('/{id}/download', [DocumentController::class, 'download'])->name('documents.download');
    });
});

// Redirect to dashboard if user tries to access root
Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/dashboard');
    }
    return redirect('/login');
});