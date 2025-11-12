<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenyebaranController;
//use App\Http\Controllers\PenyebaranTokoController;
use App\Http\Controllers\HomeController;
use App\Models\CustomerService;
use App\Http\Controllers\DataDonaturController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/debug', [HomeController::class, 'debug']); // Debug route with simple data


Route::get('/kalkulator', function () {
    return view('kalkulator');
});

Route::get('/crm', function () {
    $nama_cs = CustomerService::pluck('name'); // sesuaikan dengan model & kolom aslinya
    return view('crm', compact('nama_cs'));
});

Route::get('/lookup-donatur', [DataDonaturController::class, 'lookup']);

use App\Http\Controllers\AbsensiController;

Route::get('/kehadiran', [AbsensiController::class, 'create'])->name('absensi.create');
Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
Route::get('/absensi/foto/{id}', [AbsensiController::class, 'foto'])->name('absensi.foto');
Route::post('/absensi/foto/{id}', [AbsensiController::class, 'submitFoto'])->name('absensi.foto.submit');


use App\Http\Controllers\AbsenCsController;

Route::get('/absen-cs', [AbsenCsController::class, 'create'])->name('absen.create');
Route::post('/absen-cs', [AbsenCsController::class, 'store'])->name('absen.store');

use App\Http\Controllers\LaporanController;

Route::get('/laporans/create', [LaporanController::class, 'create'])->name('laporans.create');
Route::post('/laporans', [LaporanController::class, 'store'])->name('laporans.store');

use App\Http\Controllers\PenyebaranTokoController;

Route::get('/penyebaran', [PenyebaranTokoController::class, 'create'])->name('penyebaran');
Route::post('/penyebaran', [PenyebaranTokoController::class, 'store'])->name('penyebaran.store');

// Halaman pengambilan
use App\Http\Controllers\PengambilanController;

Route::get('/pengambilan', [PengambilanController::class, 'create'])->name('pengambilan.form');
Route::post('/pengambilan', [PengambilanController::class, 'store'])->name('pengambilan.store');



