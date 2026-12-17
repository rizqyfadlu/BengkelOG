<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Models\ExecutiveBroadcast;

// Halaman Utama Publik
Route::get('/', function () {
    $standards = \App\Models\ServiceStandard::orderBy('id')->get();
    return view('welcome', compact('standards'));
})->name('home');

// Sajikan Logo & Favicon langsung dari folder public/ untuk Vercel
Route::get('/logo-bengkelog.png', function () {
    return response()->file(public_path('logo-bengkelog.png'), [
        'Content-Type' => 'image/png',
        'Cache-Control' => 'public, max-age=86400',
    ]);
});

Route::get('/favicon.png', function () {
    return response()->file(public_path('favicon.png'), [
        'Content-Type' => 'image/png',
        'Cache-Control' => 'public, max-age=86400',
    ]);
});

// Saklar 2 Bahasa (ID / EN)
Route::get('/lang/{locale}', [AuthController::class, 'switchLang'])->name('lang.switch');

// Autentikasi Manual (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register/check', [AuthController::class, 'checkRegisterAvailability'])
        ->middleware('throttle:3,120')
        ->name('register.check');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password/token', [AuthController::class, 'issueResetToken'])
        ->middleware('throttle:3,120')
        ->name('password.token');
});

// Halaman Reset Password via Link EmailJS
Route::get('/reset-password', [AuthController::class, 'showResetForm'])->name('password.reset.form');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Rute Terproteksi (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // API Ringan Cek Status Broadcast Real-Time (Tanpa Refresh)
    Route::get('/api/broadcast-status', function () {
        $bc = ExecutiveBroadcast::where('is_active', true)->latest()->first();
        return response()->json([
            'active' => (bool) $bc,
            'id' => $bc?->id,
            'title' => $bc?->title,
            'message' => $bc?->message,
        ]);
    })->name('api.broadcast.status');

    // Dashboard User (Garasi & Jadwal Servis)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/vehicles', [DashboardController::class, 'storeVehicle'])->name('vehicles.store');
    Route::put('/vehicles/{vehicle}', [DashboardController::class, 'updateVehicle'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [DashboardController::class, 'destroyVehicle'])->name('vehicles.destroy');
    Route::post('/vehicles/{vehicle}/odometer', [DashboardController::class, 'updateOdometer'])->name('vehicles.odometer');
    Route::post('/vehicles/{vehicle}/fuel', [DashboardController::class, 'storeFuel'])->name('vehicles.fuel');
    Route::delete('/fuel-logs/{fuelLog}', [DashboardController::class, 'destroyFuel'])->name('fuel.destroy');
    Route::post('/reminders/{reminder}/complete', [DashboardController::class, 'completeReminder'])->name('reminders.complete');

    // Profil & Buku Servis Cetak
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [DashboardController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('/logbook/print', [DashboardController::class, 'printLogbook'])->name('logbook.print');

    // Panel Admin (Khusus Admin)
    Route::middleware('role:admin,owner')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/standards', [AdminController::class, 'storeStandard'])->name('standards.store');
        Route::put('/standards/{standard}', [AdminController::class, 'updateStandard'])->name('standards.update');
        Route::delete('/standards/{standard}', [AdminController::class, 'destroyStandard'])->name('standards.destroy');
    });

    // Panel Owner / CEO (Khusus Role Owner + Gerbang PIN)
    Route::middleware('role:owner')->prefix('owner')->name('owner.')->group(function () {
        Route::get('/', [OwnerController::class, 'index'])->name('index');
        Route::post('/verify-pin', [OwnerController::class, 'verifyPin'])->name('verify-pin');
        Route::post('/lock-pin', [OwnerController::class, 'lockPin'])->name('lock-pin');
        Route::post('/update-pin', [OwnerController::class, 'updatePin'])->name('update-pin');
        Route::post('/broadcast', [OwnerController::class, 'sendBroadcast'])->name('broadcast');
        Route::post('/broadcast/stop', [OwnerController::class, 'stopBroadcast'])->name('broadcast.stop');
        Route::post('/users/{user}/role', [OwnerController::class, 'updateRole'])->name('users.role');
        Route::patch('/users/{user}/name', [OwnerController::class, 'updateUserName'])->name('users.name');
        Route::delete('/users/{user}', [OwnerController::class, 'destroyUser'])->name('users.destroy');
        Route::delete('/vehicles/{vehicle}', [OwnerController::class, 'destroyVehicle'])->name('vehicles.destroy');
        Route::delete('/audit-logs/bulk-destroy', [OwnerController::class, 'bulkDestroyAuditLogs'])->name('audit-logs.bulk-destroy');
        Route::delete('/audit-logs/{auditLog}', [OwnerController::class, 'destroyAuditLog'])->name('audit-logs.destroy');
        Route::delete('/audit-logs', [OwnerController::class, 'clearAuditLogs'])->name('audit-logs.clear');
    });
});