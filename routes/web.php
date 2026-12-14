<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArmadaController;


Route::get('/', function () {
    return redirect()->route('armada.index');
});


Route::get('/armada', [ArmadaController::class, 'index'])->name('armada.index');
Route::post('/armada', [ArmadaController::class, 'store'])->name('armada.store');
Route::get('/armada/{id}/edit', [ArmadaController::class, 'edit'])->name('armada.edit');
Route::put('/armada/{id}', [ArmadaController::class, 'update'])->name('armada.update');
Route::delete('/armada/{id}', [ArmadaController::class, 'destroy'])->name('armada.destroy');