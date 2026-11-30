<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\VendorController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('barangs', BarangController::class);
Route::resource('raks', RakController::class);
Route::resource('vendors', VendorController::class);
