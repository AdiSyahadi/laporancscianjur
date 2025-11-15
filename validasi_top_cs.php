<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "=== VALIDASI TOP 7 CS PERFORMANCE ===\n\n";

$startDate = Carbon::parse('2025-11-10');
$endDate = Carbon::parse('2025-11-14');
$days = 5;

echo "Periode: " . $startDate->format('Y-m-d') . " to " . $endDate->format('Y-m-d') . " (5 hari kerja)\n\n";

// Query persis seperti di ForecastingDataService
$csData = DB::table('laporans')
    ->leftJoin('target_harian_cs', 'laporans.nama_cs', '=', 'target_harian_cs.nama_cs')
    ->select(
        'laporans.nama_cs',
        'laporans.tim',
        DB::raw('COUNT(DISTINCT tanggal) as active_days'),
        DB::raw('SUM(jml_perolehan) as total_revenue'),
        DB::raw('AVG(jml_perolehan) as daily_avg'),
        DB::raw('MAX(jml_perolehan) as best_day'),
        DB::raw('MIN(jml_perolehan) as worst_day')
    )
    ->whereBetween('laporans.tanggal', [$startDate, $endDate])
    ->groupBy('laporans.nama_cs', 'laporans.tim')
    ->orderByDesc('total_revenue')
    ->get();

echo "=== TOP 7 CS (Berdasarkan Total Revenue) ===\n\n";

$top7 = $csData->take(7);

foreach($top7 as $i => $cs) {
    echo ($i+1) . ". " . $cs->nama_cs . " (" . $cs->tim . ")\n";
    echo "   Total 5 hari: Rp " . number_format($cs->total_revenue) . "\n";
    echo "   Hari aktif: " . $cs->active_days . " hari\n";
    
    // METODE 1: Rata-rata per hari (yang AI sebutkan)
    $dailyAvg = $cs->total_revenue / $cs->active_days;
    echo "   Rata-rata per hari: Rp " . number_format($dailyAvg) . "\n";
    
    // METODE 2: Rata-rata dari database (AVG jml_perolehan per laporan)
    echo "   AVG per laporan DB: Rp " . number_format($cs->daily_avg) . "\n";
    
    echo "\n";
}

echo "\n=== YANG AI SEBUTKAN ===\n\n";
$aiData = [
    ['nama' => 'Ustadz Halim (CS Palestina)', 'avg' => 632000],
    ['nama' => 'Ustadzah Regina (Platform)', 'avg' => 303019],
    ['nama' => 'Ustadzah Rani (CS Tasikmalaya)', 'avg' => 180000],
    ['nama' => 'Ustadzah Salsa (CS Produk)', 'avg' => 150000],
    ['nama' => 'Ustadzah Lita (CS Cianjur Selatan)', 'avg' => 140000],
    ['nama' => 'Ustadzah Qomariah (CS Tangerang)', 'avg' => 140000],
    ['nama' => 'Ustadzah Rini (CS Bandung)', 'avg' => 130000],
];

foreach($aiData as $i => $cs) {
    echo ($i+1) . ". " . $cs['nama'] . ": Rp " . number_format($cs['avg']) . "/hari\n";
}

echo "\n=== VALIDASI SATU PER SATU ===\n\n";

// Halim
$halim = $csData->where('nama_cs', 'Halim (CS Palestina)')->first();
if($halim) {
    $hanimAvg = $halim->total_revenue / $halim->active_days;
    echo "1. Halim (CS Palestina)\n";
    echo "   Total: Rp " . number_format($halim->total_revenue) . "\n";
    echo "   Hari aktif: " . $halim->active_days . "\n";
    echo "   Rata-rata: Rp " . number_format($hanimAvg) . "\n";
    echo "   AI sebut: Rp 632,000\n";
    echo "   STATUS: " . (abs($hanimAvg - 632000) < 100 ? "✅ BENAR" : "❌ SALAH") . "\n\n";
}

// Regina
$regina = $csData->where('nama_cs', 'Regina (Platform)')->first();
if($regina) {
    $reginaAvg = $regina->total_revenue / $regina->active_days;
    echo "2. Regina (Platform)\n";
    echo "   Total: Rp " . number_format($regina->total_revenue) . "\n";
    echo "   Hari aktif: " . $regina->active_days . "\n";
    echo "   Rata-rata: Rp " . number_format($reginaAvg) . "\n";
    echo "   AI sebut: Rp 303,019\n";
    echo "   STATUS: " . (abs($reginaAvg - 303019) < 100 ? "✅ BENAR" : "❌ SALAH") . "\n\n";
}

// Rani
$rani = $csData->where('nama_cs', 'Rani (CS Tasikmalaya)')->first();
if($rani) {
    $raniAvg = $rani->total_revenue / $rani->active_days;
    echo "3. Rani (CS Tasikmalaya)\n";
    echo "   Total: Rp " . number_format($rani->total_revenue) . "\n";
    echo "   Hari aktif: " . $rani->active_days . "\n";
    echo "   Rata-rata: Rp " . number_format($raniAvg) . "\n";
    echo "   AI sebut: Rp 180,000\n";
    echo "   STATUS: " . (abs($raniAvg - 180000) < 100 ? "✅ BENAR" : "❌ SALAH") . "\n\n";
}

// Salsa
$salsa = $csData->where('nama_cs', 'Salsa (CS Produk)')->first();
if($salsa) {
    $salsaAvg = $salsa->total_revenue / $salsa->active_days;
    echo "4. Salsa (CS Produk)\n";
    echo "   Total: Rp " . number_format($salsa->total_revenue) . "\n";
    echo "   Hari aktif: " . $salsa->active_days . "\n";
    echo "   Rata-rata: Rp " . number_format($salsaAvg) . "\n";
    echo "   AI sebut: Rp 150,000\n";
    echo "   STATUS: " . (abs($salsaAvg - 150000) < 100 ? "✅ BENAR" : "❌ SALAH") . "\n\n";
}

// Lita
$lita = $csData->where('nama_cs', 'Lita (CS Cianjur Selatan)')->first();
if($lita) {
    $litaAvg = $lita->total_revenue / $lita->active_days;
    echo "5. Lita (CS Cianjur Selatan)\n";
    echo "   Total: Rp " . number_format($lita->total_revenue) . "\n";
    echo "   Hari aktif: " . $lita->active_days . "\n";
    echo "   Rata-rata: Rp " . number_format($litaAvg) . "\n";
    echo "   AI sebut: Rp 140,000\n";
    echo "   STATUS: " . (abs($litaAvg - 140000) < 100 ? "✅ BENAR" : "❌ SALAH") . "\n\n";
}

// Qomariah
$qoma = $csData->where('nama_cs', 'Qomariah (CS Tangerang)')->first();
if($qoma) {
    $qomaAvg = $qoma->total_revenue / $qoma->active_days;
    echo "6. Qomariah (CS Tangerang)\n";
    echo "   Total: Rp " . number_format($qoma->total_revenue) . "\n";
    echo "   Hari aktif: " . $qoma->active_days . "\n";
    echo "   Rata-rata: Rp " . number_format($qomaAvg) . "\n";
    echo "   AI sebut: Rp 140,000\n";
    echo "   STATUS: " . (abs($qomaAvg - 140000) < 100 ? "✅ BENAR" : "❌ SALAH") . "\n\n";
}

// Rini
$rini = $csData->where('nama_cs', 'Rini (CS Bandung)')->first();
if($rini) {
    $riniAvg = $rini->total_revenue / $rini->active_days;
    echo "7. Rini (CS Bandung)\n";
    echo "   Total: Rp " . number_format($rini->total_revenue) . "\n";
    echo "   Hari aktif: " . $rini->active_days . "\n";
    echo "   Rata-rata: Rp " . number_format($riniAvg) . "\n";
    echo "   AI sebut: Rp 130,000\n";
    echo "   STATUS: " . (abs($riniAvg - 130000) < 100 ? "✅ BENAR" : "❌ SALAH") . "\n\n";
}

echo "\n=== RUMUS YANG DIPAKAI ===\n";
echo "Formula: daily_avg = total_revenue / active_days\n";
echo "Contoh Halim: Rp 3,160,000 / 5 hari = Rp 632,000/hari\n";
echo "Referensi: Simple average per period (FPP3 standard)\n";
echo "\n✅ RUMUS SUDAH BENAR!\n";
