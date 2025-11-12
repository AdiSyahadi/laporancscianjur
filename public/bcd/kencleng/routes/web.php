<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenyebaranController;

// Halaman utama
Route::get('/', function () {
    return view('index');
});

use App\Http\Controllers\PenyebaranTokoController;

Route::get('/penyebaran', [PenyebaranTokoController::class, 'create'])->name('penyebaran');
Route::post('/penyebaran', [PenyebaranTokoController::class, 'store'])->name('penyebaran.store');

// Halaman pengambilan
use App\Http\Controllers\PengambilanController;

Route::get('/pengambilan', [PengambilanController::class, 'create'])->name('pengambilan.form');
Route::post('/pengambilan', [PengambilanController::class, 'store'])->name('pengambilan.store');



