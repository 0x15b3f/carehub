<?php

use App\Http\Controllers\AdminUserStatusController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProviderPhotoController;
use Illuminate\Support\Facades\Route;

// ---------- الحساب ----------
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:30,1')->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:30,1')->name('register.store');
Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendReset'])->middleware('throttle:10,1')->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:10,1')->name('password.update');

// ---------- الصفحات ----------
Route::get('/', [PageController::class, 'landing'])->name('landing');

Route::get('/pages/{page}', [PageController::class, 'show'])
    ->where('page', '[a-z0-9\-]+(\.html)?')
    ->name('pages.show');

// ---------- صورة مقدم الخدمة ----------
Route::get('/provider-photo/{user:public_id}', [ProviderPhotoController::class, 'show'])->name('provider.photo');

// ---------- اعتماد الحسابات (إدارة فقط) ----------
Route::post('/admin/users/{user:public_id}/status', [AdminUserStatusController::class, 'update'])
    ->middleware(['role:admin'])
    ->name('admin.users.status');

// ---------- روابط HTML القديمة ----------
Route::get('/index.html', fn () => redirect('/', 301));
Route::get('/login.html', fn () => redirect('/login', 301));
Route::get('/register.html', fn () => redirect('/register', 301));
