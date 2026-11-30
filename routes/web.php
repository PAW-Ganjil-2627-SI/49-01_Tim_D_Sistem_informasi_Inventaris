<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\RakController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('barangs', BarangController::class);
Route::resource('raks', RakController::class);