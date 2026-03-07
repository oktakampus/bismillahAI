<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Admin\AiSettingController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated User System (Dashboard, Chat, & Profile)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active_user'])->group(function () {
    
    // DASHBOARD & CHAT SYSTEM
    Route::get('/dashboard/{id?}', [ChatController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chat/{id}', [ChatController::class, 'index'])->name('chat.show');
    
    // API Route untuk mengirim pesan
    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');

    // FITUR BARU: Hapus Riwayat Chat
    // Kita gunakan DELETE agar sesuai standar RESTful API
    Route::delete('/chat/{id}', [ChatController::class, 'destroy'])->name('chat.destroy');

    // PROFILE MANAGEMENT
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Login, Register, dsb)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Admin Panel System
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'isAdmin', 'active_user'])
    ->prefix('admin')
    ->group(function() {

        /* AI SETTINGS */
        Route::get('/settings', [AiSettingController::class, 'index'])->name('admin.settings.index');
        Route::post('/settings', [AiSettingController::class, 'update'])->name('admin.settings.update');

        /* USERS MANAGEMENT (CRUD) */
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/users/store', [UserController::class, 'store'])->name('admin.users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::post('/users/{id}/update', [UserController::class, 'update'])->name('admin.users.update');
        Route::post('/users/{id}/delete', [UserController::class, 'delete'])->name('admin.users.delete');
        Route::post('/users/{id}/toggle', [UserController::class, 'toggle'])->name('admin.users.toggle');
        Route::post('/users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('admin.users.reset-password');
});