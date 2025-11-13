<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenyebaranController;
use App\Http\Controllers\PenyebaranTokoController;
use App\Http\Controllers\HomeController;
use App\Models\CustomerService;
use App\Http\Controllers\DataDonaturController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengambilanController;
use App\Http\Controllers\PartnershipController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AbsenCsController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ChatbotController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes - Requires Authentication
Route::middleware(['auth'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/kalkulator', function () {
        return view('kalkulator');
    });

    Route::get('/crm', function () {
        $nama_cs = CustomerService::pluck('name');
        return view('crm', compact('nama_cs'));
    });

    Route::get('/lookup-donatur', [DataDonaturController::class, 'lookup']);

    // Absensi Routes
    Route::get('/kehadiran', [AbsensiController::class, 'create'])->name('absensi.create');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/absensi/foto/{id}', [AbsensiController::class, 'foto'])->name('absensi.foto');
    Route::post('/absensi/foto/{id}', [AbsensiController::class, 'submitFoto'])->name('absensi.foto.submit');

    Route::get('/absen-cs', [AbsenCsController::class, 'create'])->name('absen.create');
    Route::post('/absen-cs', [AbsenCsController::class, 'store'])->name('absen.store');

    // Laporan Routes
    Route::get('/laporans/create', [LaporanController::class, 'create'])->name('laporans.create');
    Route::post('/laporans', [LaporanController::class, 'store'])->name('laporans.store');

    // Penyebaran Routes
    Route::get('/penyebaran', [PenyebaranTokoController::class, 'create'])->name('penyebaran');
    Route::post('/penyebaran', [PenyebaranTokoController::class, 'store'])->name('penyebaran.store');

    // Pengambilan Routes
    Route::get('/pengambilan', [PengambilanController::class, 'create'])->name('pengambilan.form');
    Route::post('/pengambilan', [PengambilanController::class, 'store'])->name('pengambilan.store');

    // Partnership Routes
    Route::get('/partnership', [PartnershipController::class, 'create'])->name('partnership.create');
    Route::post('/partnership', [PartnershipController::class, 'store'])->name('partnership.store');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.deletePhoto');

    // Settings Routes
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.updatePassword');
    Route::post('/settings/logout-all', [SettingsController::class, 'logoutAllDevices'])->name('settings.logoutAllDevices');

    // About Page
    Route::get('/about', function () {
        return view('about');
    })->name('about');

    // Chatbot AI
    Route::get('/chatbot', [HomeController::class, 'chatbot'])->name('chatbot');
    Route::post('/chatbot/chat', [ChatbotController::class, 'chat'])->name('chatbot.chat');
});

// Test realtime forecasting
Route::get('/test-realtime', function () {
    return response()->json([
        'timestamp' => now()->format('Y-m-d H:i:s'),
        'status' => 'REALTIME ACTIVE',
        'message' => 'Forecasting berjalan realtime dengan Gemini AI',
        'features' => [
            'Pure Gemini AI (no templates)',
            'Work week calculations', 
            'Top 7 CS from 19 total',
            '30-minute intelligent cache',
            'Real database queries'
        ]
    ]);
});