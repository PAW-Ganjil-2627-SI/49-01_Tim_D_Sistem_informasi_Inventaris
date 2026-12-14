<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ArmadaController;

// Redirect halaman awal ke login atau dashboard
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

// Guest Routes (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Routes (Admin & User bisa melihat dashboard dan 4 modul)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Akses READ (semua user yang login)
    Route::get('/barangs', [BarangController::class, 'index'])->name('barangs.index');
    Route::get('/raks', [RakController::class, 'index'])->name('raks.index');
    Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
    Route::get('/armada', [ArmadaController::class, 'index'])->name('armada.index');

    // Akses WRITE / CREATE / UPDATE / DELETE (khusus role admin)
    Route::middleware('admin')->group(function () {
        Route::resource('barangs', BarangController::class)->except(['index']);
        Route::resource('raks', RakController::class)->except(['index']);
        Route::resource('vendors', VendorController::class)->except(['index', 'show']);
        Route::resource('armada', ArmadaController::class)->except(['index']);
    });

    // Detail Vendor (bisa diakses admin maupun user)
    Route::get('/vendors/{vendor}', [VendorController::class, 'show'])->name('vendors.show');
});
Route::get('/api/raks', function () { return \App\Models\Rak::all(); });

// Public API Endpoint
Route::get('/api/barangs', function () {
    return \App\Models\Barang::all();
});

// API Endpoint Armada (Individu D)
Route::get('/api/armada', function () {
    return \App\Models\Armada::all();
});
