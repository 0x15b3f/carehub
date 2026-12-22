<?php

use App\Http\Controllers\AdminComplaintController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminCertificateController;
use App\Http\Controllers\AdminUserStatusController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingPhotoController;
use App\Http\Controllers\LabDashboardController;
use App\Http\Controllers\PharmacyDashboardController;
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

Route::get("/admin/booking-photos/{photo}", [BookingPhotoController::class, "show"])
    ->middleware("role:admin")->name("admin.booking-photos.show");

// ---------- إنشاء الطلبات (عميل) ----------
Route::middleware(['role:customer'])->prefix('bookings')->name('bookings.')->group(function () {
    Route::post('/service', [BookingController::class, 'service'])->name('service');
    Route::post('/lab', [BookingController::class, 'lab'])->name('lab');
    Route::post('/pharmacy', [BookingController::class, 'pharmacy'])->name('pharmacy');
});

// ---------- لوحة المعمل ----------
Route::middleware(['role:lab'])->prefix('lab')->name('lab.')->group(function () {
    Route::patch('/bookings/{booking}/status', [LabDashboardController::class, 'updateStatus'])->name('bookings.status');
    Route::post('/bookings/{booking}/result', [LabDashboardController::class, 'publishResult'])->name('bookings.result');
});

// ---------- لوحة الصيدلية ----------
Route::middleware(['role:pharmacy'])->prefix('pharmacy')->name('pharmacy.')->group(function () {
    Route::patch('/orders/{order}/status', [PharmacyDashboardController::class, 'updateStatus'])->name('orders.status');
    Route::patch('/orders/{order}/total', [PharmacyDashboardController::class, 'setTotal'])->name('orders.total');
});

// ---------- اعتماد الحسابات (إدارة فقط) ----------
Route::post('/admin/users/{user:public_id}/status', [AdminUserStatusController::class, 'update'])
    ->middleware(['role:admin'])
    ->name('admin.users.status');

// ---------- إدارة المستخدمين (إدارة فقط) ----------
Route::middleware(['role:admin'])->prefix('admin/users')->name('admin.users.')->group(function () {
    Route::get('/{user:public_id}/certificate', [AdminCertificateController::class, 'download'])->name('certificate');
    Route::patch('/{user:public_id}', [AdminUserController::class, 'update'])->name('update');
    Route::post('/{user:public_id}/password', [AdminUserController::class, 'resetPassword'])->name('password');
    Route::delete('/{user:public_id}', [AdminUserController::class, 'destroy'])->name('destroy');
});

// ---------- إدارة دليل الخدمات (إدارة فقط) ----------
Route::middleware(['role:admin'])->prefix('admin/services')->name('admin.services.')->group(function () {
    Route::post('/', [AdminServiceController::class, 'store'])->name('store');
    Route::patch('/{service}', [AdminServiceController::class, 'update'])->name('update');
    Route::post('/{service}/toggle', [AdminServiceController::class, 'toggle'])->name('toggle');
});

// ---------- حالات الطلبات والشكاوى (إدارة فقط) ----------
Route::middleware(['role:admin'])->prefix('admin/orders')->name('admin.orders.')->group(function () {
    Route::patch('/{type}/{id}/status', [AdminOrderController::class, 'updateStatus'])
        ->whereIn('type', ['service', 'lab', 'pharmacy'])
        ->whereNumber('id')
        ->name('status');
});

Route::middleware(['role:admin'])->prefix('admin/complaints')->name('admin.complaints.')->group(function () {
    Route::patch('/{complaint}', [AdminComplaintController::class, 'reply'])->name('reply');
});

// ---------- روابط HTML القديمة ----------
Route::get('/index.html', fn () => redirect('/', 301));
Route::get('/login.html', fn () => redirect('/login', 301));
Route::get('/register.html', fn () => redirect('/register', 301));

