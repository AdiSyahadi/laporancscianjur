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
use App\Http\Controllers\CsBlockController;

// PWA Splash Screen (Public - No Auth)
Route::get('/splash', function () {
    return response()->file(public_path('splash.html'));
})->name('splash');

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
        // Ambil nama CS dan tim dari model CustomerService
        $nama_cs = CustomerService::orderBy('name')->pluck('name');
        $teams = CustomerService::distinct('team')->orderBy('team')->pluck('team');
        return view('crm', compact('nama_cs', 'teams'));
    });

    Route::get('/lookup-donatur', [DataDonaturController::class, 'lookup']);
    
    // Reverse Geocoding Proxy (untuk menghindari CORS)
    Route::get('/geocode-reverse', function () {
        $lat = request('lat');
        $lon = request('lon');
        $format = request('format', 'json');
        $countrycodes = request('countrycodes');
        
        if (!$lat || !$lon) {
            return response()->json(['error' => 'Missing lat/lon'], 400);
        }
        
        try {
            $client = new \GuzzleHttp\Client();
            $queryParams = [
                'lat' => $lat,
                'lon' => $lon,
                'format' => $format
            ];
            
            if ($countrycodes) {
                $queryParams['countrycodes'] = $countrycodes;
            }
            
            $response = $client->get("https://nominatim.openstreetmap.org/reverse", [
                'query' => $queryParams,
                'headers' => [
                    'User-Agent' => 'AB-Barat-Laravel-App/1.0',
                    'Accept' => 'application/json'
                ]
            ]);
            
            return response($response->getBody(), 200)
                ->header('Content-Type', 'application/json');
        } catch (\Exception $e) {
            return response()->json(['error' => 'Geocoding failed', 'message' => $e->getMessage()], 500);
        }
    });
    
    // Forward Geocoding/Search Proxy (untuk menghindari CORS)
    Route::get('/geocode-search', function () {
        $query = request('q');
        $limit = request('limit', 1);
        $countrycodes = request('countrycodes');
        $viewbox = request('viewbox');
        $bounded = request('bounded');
        
        if (!$query) {
            return response()->json(['error' => 'Missing query'], 400);
        }
        
        try {
            $client = new \GuzzleHttp\Client();
            $queryParams = [
                'q' => $query,
                'format' => 'json',
                'limit' => $limit
            ];
            
            if ($countrycodes) $queryParams['countrycodes'] = $countrycodes;
            if ($viewbox) $queryParams['viewbox'] = $viewbox;
            if ($bounded) $queryParams['bounded'] = $bounded;
            
            $response = $client->get("https://nominatim.openstreetmap.org/search", [
                'query' => $queryParams,
                'headers' => [
                    'User-Agent' => 'AB-Barat-Laravel-App/1.0',
                    'Accept' => 'application/json'
                ]
            ]);
            
            return response($response->getBody(), 200)
                ->header('Content-Type', 'application/json');
        } catch (\Exception $e) {
            return response()->json(['error' => 'Geocoding search failed', 'message' => $e->getMessage()], 500);
        }
    });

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

    // CS Blocking Routes
    Route::get('/blokir-cs', [CsBlockController::class, 'index'])->name('blokir-cs');
    Route::post('/blokir-cs', [CsBlockController::class, 'store'])->name('blokir-cs.store');
    Route::get('/status-cs', [CsBlockController::class, 'statusIndex'])->name('status-cs');
    Route::put('/status-cs/{id}', [CsBlockController::class, 'update'])->name('status-cs.update');
    Route::delete('/status-cs/{id}', [CsBlockController::class, 'destroy'])->name('status-cs.destroy');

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
    Route::post('/chatbot/clear-history', [ChatbotController::class, 'clearHistory'])->name('chatbot.clear');
    Route::post('/chatbot/get-history', [ChatbotController::class, 'getHistory'])->name('chatbot.history');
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