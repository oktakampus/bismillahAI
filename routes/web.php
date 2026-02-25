<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Admin\AiSettingController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

// Menambahkan 'active_user' agar user nonaktif tidak bisa masuk dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'active_user'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

// Menambahkan 'active_user' ke grup Profile
Route::middleware(['auth', 'active_user'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| CHAT SYSTEM (VERSI FINAL)
|--------------------------------------------------------------------------
*/

// Menambahkan 'active_user' agar user nonaktif tidak bisa mengirim pesan
Route::middleware(['auth', 'active_user'])->group(function () {
    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
});

// Menambahkan 'active_user' agar user nonaktif tidak bisa melihat halaman chat
Route::middleware(['auth', 'active_user', 'notAdmin'])->group(function(){
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
});

/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

// Menambahkan 'active_user' untuk Admin (mencegah Admin nonaktif mengakses panel)
Route::middleware(['auth', 'isAdmin', 'active_user'])
->prefix('admin')
->group(function(){

    /* AI SETTINGS */
    Route::get('/settings', [AiSettingController::class,'index']);
    Route::post('/settings', [AiSettingController::class,'update']);

    /* USERS CRUD */
    Route::get('/users', [UserController::class,'index']);
    Route::get('/users/create', [UserController::class,'create']);
    Route::post('/users/store', [UserController::class,'store']);

    Route::get('/users/{id}/edit', [UserController::class,'edit']);
    Route::post('/users/{id}/update', [UserController::class,'update']);

    Route::post('/users/{id}/delete', [UserController::class,'delete']);
    Route::post('/users/{id}/toggle', [UserController::class,'toggle']);
    Route::post('/users/{id}/reset-password', [UserController::class,'resetPassword']);
});