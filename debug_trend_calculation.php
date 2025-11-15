<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "=== DEBUG TREND CALCULATION ===\n\n";

$today = Carbon::today();

// Current month (partial - dari tanggal 1 sampai hari ini)
$currentMonthStart = $today->copy()->startOfMonth();
$currentMonthEnd = $today;

// Last month (bulan lalu lengkap)
$lastMonthStart = $today->copy()->subMonth()->startOfMonth();
$lastMonthEnd = $today->copy()->subMonth()->endOfMonth();

// 2 months ago
$twoMonthsStart = $today->copy()->subMonths(2)->startOfMonth();
$twoMonthsEnd = $today->copy()->subMonths(2)->endOfMonth();

// 3 months ago
$threeMonthsStart = $today->copy()->subMonths(3)->startOfMonth();
$threeMonthsEnd = $today->copy()->subMonths(3)->endOfMonth();

echo "Periode:\n";
echo "- Current: " . $currentMonthStart->format('Y-m-d') . " to " . $currentMonthEnd->format('Y-m-d') . "\n";
echo "- Last: " . $lastMonthStart->format('Y-m-d') . " to " . $lastMonthEnd->format('Y-m-d') . "\n";
echo "- 2 Months Ago: " . $twoMonthsStart->format('Y-m-d') . " to " . $twoMonthsEnd->format('Y-m-d') . "\n";
echo "- 3 Months Ago: " . $threeMonthsStart->format('Y-m-d') . " to " . $threeMonthsEnd->format('Y-m-d') . "\n\n";

// Get monthly averages
$months = [];

// 3 months ago
$data3 = DB::table('laporans')
    ->selectRaw('SUM(jml_perolehan) as total, COUNT(DISTINCT tanggal) as days')
    ->whereBetween('tanggal', [$threeMonthsStart, $threeMonthsEnd])
    ->first();
$avg3 = $data3->days > 0 ? $data3->total / $data3->days : 0;
$months[0] = $avg3;
echo "3 Months Ago (" . $threeMonthsStart->format('M Y') . "):\n";
echo "  Total: Rp " . number_format($data3->total) . "\n";
echo "  Days: " . $data3->days . "\n";
echo "  Avg Daily: Rp " . number_format($avg3) . "\n\n";

// 2 months ago
$data2 = DB::table('laporans')
    ->selectRaw('SUM(jml_perolehan) as total, COUNT(DISTINCT tanggal) as days')
    ->whereBetween('tanggal', [$twoMonthsStart, $twoMonthsEnd])
    ->first();
$avg2 = $data2->days > 0 ? $data2->total / $data2->days : 0;
$months[1] = $avg2;
echo "2 Months Ago (" . $twoMonthsStart->format('M Y') . "):\n";
echo "  Total: Rp " . number_format($data2->total) . "\n";
echo "  Days: " . $data2->days . "\n";
echo "  Avg Daily: Rp " . number_format($avg2) . "\n\n";

// Last month
$dataLast = DB::table('laporans')
    ->selectRaw('SUM(jml_perolehan) as total, COUNT(DISTINCT tanggal) as days')
    ->whereBetween('tanggal', [$lastMonthStart, $lastMonthEnd])
    ->first();
$avgLast = $dataLast->days > 0 ? $dataLast->total / $dataLast->days : 0;
$months[2] = $avgLast;
echo "Last Month (" . $lastMonthStart->format('M Y') . "):\n";
echo "  Total: Rp " . number_format($dataLast->total) . "\n";
echo "  Days: " . $dataLast->days . "\n";
echo "  Avg Daily: Rp " . number_format($avgLast) . "\n\n";

// Current month (partial)
$dataCurrent = DB::table('laporans')
    ->selectRaw('SUM(jml_perolehan) as total, COUNT(DISTINCT tanggal) as days')
    ->whereBetween('tanggal', [$currentMonthStart, $currentMonthEnd])
    ->first();
$avgCurrent = $dataCurrent->days > 0 ? $dataCurrent->total / $dataCurrent->days : 0;
echo "Current Month (" . $currentMonthStart->format('M Y') . " - PARTIAL):\n";
echo "  Total: Rp " . number_format($dataCurrent->total) . "\n";
echo "  Days: " . $dataCurrent->days . "\n";
echo "  Avg Daily: Rp " . number_format($avgCurrent) . "\n\n";

// Linear regression calculation
echo "=== LINEAR REGRESSION (3 Months) ===\n\n";

$n = 3;
$sumX = 0 + 1 + 2; // months 0, 1, 2
$sumY = $months[0] + $months[1] + $months[2];
$sumXY = (0 * $months[0]) + (1 * $months[1]) + (2 * $months[2]);
$sumX2 = 0 + 1 + 4; // 0^2 + 1^2 + 2^2

echo "Data points:\n";
echo "  Month 0 (3 months ago): Rp " . number_format($months[0]) . "\n";
echo "  Month 1 (2 months ago): Rp " . number_format($months[1]) . "\n";
echo "  Month 2 (last month): Rp " . number_format($months[2]) . "\n\n";

echo "Regression variables:\n";
echo "  n = " . $n . "\n";
echo "  sumX = " . $sumX . "\n";
echo "  sumY = Rp " . number_format($sumY) . "\n";
echo "  sumXY = Rp " . number_format($sumXY) . "\n";
echo "  sumX2 = " . $sumX2 . "\n\n";

$denominator = ($n * $sumX2) - ($sumX * $sumX);
echo "Denominator: (n × sumX2) - (sumX × sumX)\n";
echo "  = (" . $n . " × " . $sumX2 . ") - (" . $sumX . " × " . $sumX . ")\n";
echo "  = " . ($n * $sumX2) . " - " . ($sumX * $sumX) . "\n";
echo "  = " . $denominator . "\n\n";

$numerator = ($n * $sumXY) - ($sumX * $sumY);
echo "Numerator: (n × sumXY) - (sumX × sumY)\n";
echo "  = (" . $n . " × " . number_format($sumXY) . ") - (" . $sumX . " × " . number_format($sumY) . ")\n";
echo "  = " . number_format($n * $sumXY) . " - " . number_format($sumX * $sumY) . "\n";
echo "  = " . number_format($numerator) . "\n\n";

$slope = $denominator != 0 ? $numerator / $denominator : 0;
echo "Slope (monthly growth rate):\n";
echo "  = numerator / denominator\n";
echo "  = " . number_format($numerator) . " / " . $denominator . "\n";
echo "  = Rp " . number_format($slope) . " per month\n\n";

// Trend classification
$trend = $slope > 1000000 ? 'strong_growth' : 
        ($slope > 0 ? 'moderate_growth' : 
        ($slope < -1000000 ? 'declining' : 'stable'));

echo "Trend Classification:\n";
echo "  Slope: Rp " . number_format($slope) . "\n";
echo "  Classification: " . $trend . "\n\n";

// Projection
$projection = $avgCurrent + $slope;
$projectionIncrease = $slope > 0 ? $slope : 0;

echo "Projection for Next Month:\n";
echo "  Current Avg: Rp " . number_format($avgCurrent) . "\n";
echo "  + Slope: Rp " . number_format($slope) . "\n";
echo "  = Projected: Rp " . number_format($projection) . "\n";
echo "  Required Increase: Rp " . number_format($projectionIncrease) . "\n\n";

echo "=== MASALAH ===\n";
if($projectionIncrease == 0) {
    echo "❌ Required increase = Rp 0 karena slope ≤ 0 (trend declining/stable)\n";
    echo "   Slope: Rp " . number_format($slope) . "\n";
    echo "   Trend: " . $trend . "\n\n";
    
    echo "PENYEBAB:\n";
    if($slope < 0) {
        echo "  - Trend DECLINING: Rata-rata bulanan menurun\n";
        echo "  - Agu: Rp " . number_format($months[0]) . "\n";
        echo "  - Sep: Rp " . number_format($months[1]) . "\n";
        echo "  - Okt: Rp " . number_format($months[2]) . "\n";
        echo "  - Slope negatif = trend turun\n";
    } else {
        echo "  - Trend STABLE: Fluktuasi kecil, slope mendekati 0\n";
        echo "  - Data bulan lalu tidak menunjukkan pertumbuhan signifikan\n";
    }
    
    echo "\nSOLUSI:\n";
    echo "  1. Jika slope negatif: Proyeksi target recovery, bukan increase\n";
    echo "  2. Jika slope stable: Proyeksi target moderat (e.g., +10%)\n";
    echo "  3. Gunakan baseline yang lebih realistis\n";
}
