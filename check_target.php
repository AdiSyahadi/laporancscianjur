<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "=== CEK TARGET HARIAN CS ===\n\n";

// Total target semua CS
$total_target = DB::table('target_harian_cs')->sum('target_harian');
echo "Total Target Harian (SEMUA CS): Rp " . number_format($total_target, 0, ',', '.') . "\n";

// Jumlah CS
$jumlah_cs = DB::table('target_harian_cs')->count();
echo "Jumlah CS dengan Target: {$jumlah_cs} CS\n\n";

// Total donasi hari ini
$today = Carbon::today();
$total_donasi = DB::table('laporans')->whereDate('tanggal', $today)->sum('jml_perolehan');
echo "Total Donasi Hari Ini ({$today->format('Y-m-d')}): Rp " . number_format($total_donasi, 0, ',', '.') . "\n\n";

// Hitung progress
if ($total_target > 0) {
    $progress = round(($total_donasi / $total_target) * 100, 1);
    echo "Target Progress: {$progress}%\n";
    echo "Formula: ({$total_donasi} / {$total_target}) x 100 = {$progress}%\n\n";
}

// CS yang aktif hari ini
$cs_aktif_hari_ini = DB::table('laporans')
    ->whereDate('tanggal', $today)
    ->distinct('nama_cs')
    ->pluck('nama_cs');

echo "CS Aktif Hari Ini: " . $cs_aktif_hari_ini->count() . " CS\n";
echo "Nama CS: " . $cs_aktif_hari_ini->implode(', ') . "\n\n";

// Total target hanya CS yang aktif hari ini
$target_cs_aktif = DB::table('target_harian_cs')
    ->whereIn('nama_cs', $cs_aktif_hari_ini)
    ->sum('target_harian');

echo "Total Target (hanya CS aktif hari ini): Rp " . number_format($target_cs_aktif, 0, ',', '.') . "\n";

if ($target_cs_aktif > 0) {
    $progress_aktif = round(($total_donasi / $target_cs_aktif) * 100, 1);
    echo "Target Progress (CS aktif): {$progress_aktif}%\n";
    echo "Formula: ({$total_donasi} / {$target_cs_aktif}) x 100 = {$progress_aktif}%\n\n";
}

echo "=== DETAIL TARGET PER CS (TOP 10) ===\n";
$targets = DB::table('target_harian_cs')
    ->select('nama_cs', 'target_harian')
    ->orderByDesc('target_harian')
    ->limit(10)
    ->get();

foreach ($targets as $t) {
    echo "{$t->nama_cs}: Rp " . number_format($t->target_harian, 0, ',', '.') . "\n";
}
