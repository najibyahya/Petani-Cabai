<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes - AI Pertanian Cabai
|--------------------------------------------------------------------------
*/

// ============================================
// PUBLIC ROUTES (Guest)
// ============================================

Route::get('/', [AuthController::class, 'landing'])->name('landing');

// Auth Routes
Route::middleware('guest')->group(function () {
    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Logout (authenticated users only)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ============================================
// USER ROUTES (Authenticated)
// ============================================

Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::post('/chat/new', [ChatController::class, 'newConversation'])->name('chat.new');
    Route::delete('/chat/{id}', [ChatController::class, 'deleteConversation'])->name('chat.delete');
});


// ============================================
// ADMIN ROUTES (Admin Only)
// ============================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/{id}/toggle', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');
        Route::post('/users/{id}/reset-password', [AdminController::class, 'resetPassword'])->name('users.reset');

        Route::get('/persona', [AdminController::class, 'aiPersona'])->name('persona');
        Route::post('/persona', [AdminController::class, 'updatePersona'])->name('persona.update');

        Route::get('/chat', [AdminController::class, 'chat'])->name('chat');
    });

// ============================================
// FALLBACK ROUTE (404)
// ============================================

Route::fallback(function () {
    return view('errors.404');
});
