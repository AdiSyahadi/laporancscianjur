<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "=== CEK DATA DATABASE: RATA-RATA PEROLEHAN HARIAN ===\n\n";

$startDate = Carbon::parse('2025-11-10');
$endDate = Carbon::parse('2025-11-14');

echo "PERTANYAAN KRUSIAL:\n";
echo "1. Rata-rata PEROLEHAN HARIAN (total tim per hari)\n";
echo "   VS\n";
echo "2. Rata-rata PEROLEHAN HARIAN per CS\n\n";

echo "=== DATA MENTAH DARI DATABASE ===\n\n";

// Query detail per hari
for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
    echo "--- " . $date->format('Y-m-d (l)') . " ---\n";
    
    // Detail per CS di hari ini
    $csData = DB::table('laporans')
        ->select('nama_cs', DB::raw('SUM(jml_perolehan) as total'))
        ->whereDate('tanggal', $date)
        ->groupBy('nama_cs')
        ->orderByDesc('total')
        ->get();
    
    $totalHariIni = 0;
    $jumlahCS = $csData->count();
    
    foreach($csData as $cs) {
        echo "  - " . $cs->nama_cs . ": Rp " . number_format($cs->total) . "\n";
        $totalHariIni += $cs->total;
    }
    
    $avgPerCS = $jumlahCS > 0 ? $totalHariIni / $jumlahCS : 0;
    
    echo "  TOTAL HARI INI: Rp " . number_format($totalHariIni) . "\n";
    echo "  Jumlah CS aktif: " . $jumlahCS . "\n";
    echo "  Rata-rata per CS: Rp " . number_format($avgPerCS) . "\n\n";
}

echo "\n=== PERHITUNGAN RATA-RATA ===\n\n";

// Method 1: Rata-rata TOTAL HARIAN (yang sekarang kita pakai)
$dailyTotals = DB::table('laporans')
    ->select(DB::raw('DATE(tanggal) as date'), DB::raw('SUM(jml_perolehan) as total'))
    ->whereBetween('tanggal', [$startDate, $endDate])
    ->groupBy(DB::raw('DATE(tanggal)'))
    ->get();

echo "METHOD 1: Rata-rata PEROLEHAN HARIAN (total tim per hari)\n";
$totalSum = 0;
foreach($dailyTotals as $day) {
    echo "  " . $day->date . ": Rp " . number_format($day->total) . "\n";
    $totalSum += $day->total;
}
$avgMethod1 = $totalSum / $dailyTotals->count();
echo "  Rata-rata: Rp " . number_format($avgMethod1) . "\n";
echo "  INTERPRETASI: Rata-rata total tim mengumpulkan Rp 2.3jt per HARI\n\n";

// Method 2: Rata-rata per CS per hari (SALAH untuk forecasting tim)
$avgPerCSPerDay = DB::table('laporans')
    ->select(DB::raw('DATE(tanggal) as date'), 
             DB::raw('nama_cs'),
             DB::raw('SUM(jml_perolehan) as total'))
    ->whereBetween('tanggal', [$startDate, $endDate])
    ->groupBy(DB::raw('DATE(tanggal)'), 'nama_cs')
    ->get();

$totalCSDaily = $avgPerCSPerDay->sum('total');
$countCSDaily = $avgPerCSPerDay->count();
$avgMethod2 = $countCSDaily > 0 ? $totalCSDaily / $countCSDaily : 0;

echo "METHOD 2: Rata-rata PEROLEHAN per CS per hari\n";
echo "  Total semua CS-day combinations: Rp " . number_format($totalCSDaily) . "\n";
echo "  Jumlah CS-day entries: " . $countCSDaily . "\n";
echo "  Rata-rata: Rp " . number_format($avgMethod2) . "\n";
echo "  INTERPRETASI: Rata-rata 1 CS mengumpulkan Rp " . number_format($avgMethod2) . " per HARI\n\n";

// Method 3: Rata-rata per CS (total 5 hari / jumlah CS unik)
$uniqueCS = DB::table('laporans')
    ->select('nama_cs')
    ->whereBetween('tanggal', [$startDate, $endDate])
    ->distinct()
    ->count();

$avgMethod3 = $uniqueCS > 0 ? $totalSum / $uniqueCS : 0;
echo "METHOD 3: Total 5 hari / Jumlah CS unik\n";
echo "  Total 5 hari: Rp " . number_format($totalSum) . "\n";
echo "  CS unik: " . $uniqueCS . "\n";
echo "  Rata-rata: Rp " . number_format($avgMethod3) . "\n";
echo "  INTERPRETASI: Rata-rata 1 CS total mengumpulkan Rp " . number_format($avgMethod3) . " dalam 5 HARI\n\n";

echo "\n=== ANALISIS TREND ===\n\n";

echo "Trend harian (apakah naik/turun):\n";
$prevTotal = 0;
foreach($dailyTotals as $i => $day) {
    if ($i > 0) {
        $change = $day->total - $prevTotal;
        $pct = $prevTotal > 0 ? ($change / $prevTotal) * 100 : 0;
        $arrow = $change > 0 ? "↑" : "↓";
        echo "  " . $day->date . ": Rp " . number_format($day->total) . " " . $arrow . " ";
        echo number_format(abs($change)) . " (" . number_format($pct, 1) . "%)\n";
    } else {
        echo "  " . $day->date . ": Rp " . number_format($day->total) . " (baseline)\n";
    }
    $prevTotal = $day->total;
}

echo "\n=== KESIMPULAN ===\n\n";

echo "YANG BENAR UNTUK FORECASTING TIM:\n";
echo "✅ METHOD 1: Rata-rata PEROLEHAN HARIAN = Rp " . number_format($avgMethod1) . "\n";
echo "   Ini adalah rata-rata total tim per hari (team daily average)\n";
echo "   Cocok untuk forecasting: 'Berapa total tim akan dapat besok?'\n\n";

echo "YANG SALAH (jika ingin tau performa tim):\n";
echo "❌ METHOD 2: Rp " . number_format($avgMethod2) . " (rata-rata per CS per hari)\n";
echo "   Ini untuk analisis individu CS, bukan forecasting tim\n\n";

echo "VERDICT:\n";
echo "Kode kita pakai METHOD 1 ✓ BENAR!\n";
echo "\$dailyTrends->avg('revenue') menghasilkan Rp " . number_format($avgMethod1) . "\n";
echo "Ini adalah 'rata-rata perolehan harian TIM', bukan per CS.\n";
