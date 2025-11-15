<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "=== ANALISIS TREND WEEKLY vs MONTHLY ===\n\n";

// Ambil data 4 minggu terakhir untuk melihat pola
$endDate = Carbon::now();
$startDate = $endDate->copy()->subDays(28);

echo "Periode Analisis: " . $startDate->format('Y-m-d') . " sampai " . $endDate->format('Y-m-d') . "\n\n";

// 1. ANALISIS PER HARI DALAM MINGGU
echo "=== 1. POLA PEROLEHAN PER HARI DALAM MINGGU ===\n\n";

$dailyPattern = DB::table('laporans')
    ->select(
        DB::raw('DAYNAME(tanggal) as hari'),
        DB::raw('DAYOFWEEK(tanggal) as day_num'),
        DB::raw('COUNT(DISTINCT tanggal) as jumlah_hari'),
        DB::raw('AVG(jml_perolehan) as rata_rata'),
        DB::raw('SUM(jml_perolehan) as total'),
        DB::raw('MIN(jml_perolehan) as minimum'),
        DB::raw('MAX(jml_perolehan) as maksimum'),
        DB::raw('STDDEV(jml_perolehan) as std_dev')
    )
    ->whereBetween('tanggal', [$startDate, $endDate])
    ->groupBy('hari', 'day_num')
    ->orderBy('day_num')
    ->get();

$totalWeekly = 0;
$maxDay = null;
$minDay = null;
$maxAvg = 0;
$minAvg = PHP_INT_MAX;

foreach($dailyPattern as $day) {
    $avg = $day->rata_rata;
    $totalWeekly += $day->total;
    
    echo strtoupper($day->hari) . ":\n";
    echo "  Rata-rata: Rp " . number_format($avg) . "\n";
    echo "  Total: Rp " . number_format($day->total) . " (dari " . $day->jumlah_hari . " hari)\n";
    echo "  Range: Rp " . number_format($day->minimum) . " - Rp " . number_format($day->maksimum) . "\n";
    echo "  Std Dev: Rp " . number_format($day->std_dev) . "\n";
    
    if($avg > $maxAvg) {
        $maxAvg = $avg;
        $maxDay = $day->hari;
    }
    if($avg < $minAvg) {
        $minAvg = $avg;
        $minDay = $day->hari;
    }
    echo "\n";
}

echo "KESIMPULAN WEEKLY:\n";
echo "  Hari tertinggi: " . strtoupper($maxDay) . " (Rp " . number_format($maxAvg) . ")\n";
echo "  Hari terendah: " . strtoupper($minDay) . " (Rp " . number_format($minAvg) . ")\n";
echo "  Gap: Rp " . number_format($maxAvg - $minAvg) . " (" . round((($maxAvg - $minAvg) / $minAvg) * 100, 1) . "%)\n";
echo "  Coefficient of Variation: " . round((($maxAvg - $minAvg) / (($maxAvg + $minAvg) / 2)) * 100, 1) . "%\n";
echo "\n";

// 2. ANALISIS PER BULAN
echo "=== 2. POLA PEROLEHAN PER BULAN (3 BULAN TERAKHIR) ===\n\n";

$monthlyPattern = DB::table('laporans')
    ->select(
        DB::raw('DATE_FORMAT(tanggal, "%Y-%m") as bulan'),
        DB::raw('COUNT(DISTINCT tanggal) as hari_aktif'),
        DB::raw('COUNT(DISTINCT nama_cs) as cs_aktif'),
        DB::raw('SUM(jml_perolehan) as total_bulan'),
        DB::raw('AVG(jml_perolehan) as rata_rata'),
        DB::raw('STDDEV(jml_perolehan) as std_dev')
    )
    ->where('tanggal', '>=', Carbon::now()->subMonths(3)->startOfMonth())
    ->groupBy('bulan')
    ->orderBy('bulan', 'desc')
    ->get();

$monthlyTotals = [];
foreach($monthlyPattern as $month) {
    $avgDaily = $month->total_bulan / $month->hari_aktif;
    $monthlyTotals[] = $month->total_bulan;
    
    echo "BULAN " . $month->bulan . ":\n";
    echo "  Total: Rp " . number_format($month->total_bulan) . "\n";
    echo "  Hari aktif: " . $month->hari_aktif . " hari\n";
    echo "  CS aktif: " . $month->cs_aktif . " CS\n";
    echo "  Rata-rata harian: Rp " . number_format($avgDaily) . "\n";
    echo "  Std Dev: Rp " . number_format($month->std_dev) . "\n";
    echo "\n";
}

if(count($monthlyTotals) >= 2) {
    $stdDevMonthly = 0;
    $avgMonthly = array_sum($monthlyTotals) / count($monthlyTotals);
    foreach($monthlyTotals as $total) {
        $stdDevMonthly += pow($total - $avgMonthly, 2);
    }
    $stdDevMonthly = sqrt($stdDevMonthly / count($monthlyTotals));
    $cvMonthly = ($stdDevMonthly / $avgMonthly) * 100;
    
    echo "KESIMPULAN MONTHLY:\n";
    echo "  Rata-rata per bulan: Rp " . number_format($avgMonthly) . "\n";
    echo "  Std Dev: Rp " . number_format($stdDevMonthly) . "\n";
    echo "  Coefficient of Variation: " . round($cvMonthly, 1) . "%\n";
    echo "\n";
}

// 3. ANALISIS CS AKTIF vs TIDAK AKTIF
echo "=== 3. ANALISIS CS AKTIF vs TIDAK AKTIF (30 HARI TERAKHIR) ===\n\n";

$last30Days = Carbon::now()->subDays(30);

$allCS = DB::table('target_harian_cs')
    ->select('nama_cs')
    ->get()
    ->pluck('nama_cs');

$activeCS = DB::table('laporans')
    ->select(
        'nama_cs',
        DB::raw('COUNT(DISTINCT tanggal) as hari_aktif'),
        DB::raw('SUM(jml_perolehan) as total'),
        DB::raw('MAX(tanggal) as terakhir_aktif')
    )
    ->where('tanggal', '>=', $last30Days)
    ->groupBy('nama_cs')
    ->get()
    ->keyBy('nama_cs');

$totalCS = $allCS->count();
$activeCount = 0;
$partialActive = 0;
$inactive = 0;

$csActivity = [];

foreach($allCS as $cs) {
    if(isset($activeCS[$cs])) {
        $days = $activeCS[$cs]->hari_aktif;
        if($days >= 20) {
            $activeCount++;
            $csActivity[] = [
                'nama' => $cs,
                'status' => 'AKTIF',
                'hari' => $days,
                'total' => $activeCS[$cs]->total,
                'terakhir' => $activeCS[$cs]->terakhir_aktif
            ];
        } else {
            $partialActive++;
            $csActivity[] = [
                'nama' => $cs,
                'status' => 'PARTIAL',
                'hari' => $days,
                'total' => $activeCS[$cs]->total,
                'terakhir' => $activeCS[$cs]->terakhir_aktif
            ];
        }
    } else {
        $inactive++;
        $csActivity[] = [
            'nama' => $cs,
            'status' => 'TIDAK AKTIF',
            'hari' => 0,
            'total' => 0,
            'terakhir' => null
        ];
    }
}

echo "RINGKASAN CS (30 hari terakhir):\n";
echo "  Total CS terdaftar: " . $totalCS . " CS\n";
echo "  Aktif (≥20 hari): " . $activeCount . " CS (" . round(($activeCount/$totalCS)*100, 1) . "%)\n";
echo "  Partial (1-19 hari): " . $partialActive . " CS (" . round(($partialActive/$totalCS)*100, 1) . "%)\n";
echo "  Tidak Aktif (0 hari): " . $inactive . " CS (" . round(($inactive/$totalCS)*100, 1) . "%)\n";
echo "\n";

// Group by status
usort($csActivity, function($a, $b) {
    $order = ['TIDAK AKTIF' => 3, 'PARTIAL' => 2, 'AKTIF' => 1];
    return $order[$a['status']] - $order[$b['status']];
});

foreach(['TIDAK AKTIF', 'PARTIAL', 'AKTIF'] as $status) {
    $filtered = array_filter($csActivity, fn($cs) => $cs['status'] == $status);
    if(count($filtered) > 0) {
        echo strtoupper($status) . " (" . count($filtered) . " CS):\n";
        foreach(array_slice($filtered, 0, 5) as $cs) {
            echo "  - " . $cs['nama'] . ": " . $cs['hari'] . " hari";
            if($cs['terakhir']) {
                echo " (terakhir: " . Carbon::parse($cs['terakhir'])->format('d M Y') . ")";
            }
            if($cs['total'] > 0) {
                echo " - Rp " . number_format($cs['total']);
            }
            echo "\n";
        }
        if(count($filtered) > 5) {
            echo "  ... dan " . (count($filtered) - 5) . " CS lainnya\n";
        }
        echo "\n";
    }
}

// 4. REKOMENDASI
echo "=== 4. REKOMENDASI FORECASTING ===\n\n";

echo "MASALAH WEEKLY FORECASTING:\n";
echo "  ✗ Gap antar hari terlalu besar (" . round((($maxAvg - $minAvg) / $minAvg) * 100, 1) . "%)\n";
echo "  ✗ Hari Jumat dominan mendistorsi rata-rata\n";
echo "  ✗ Prediksi daily tidak reliable karena volatilitas tinggi\n";
echo "  ✗ CS tidak konsisten aktif setiap hari\n";
echo "\n";

echo "KEUNTUNGAN MONTHLY FORECASTING:\n";
echo "  ✓ Lebih stabil dan smoothing fluktuasi harian\n";
echo "  ✓ Pola lebih jelas untuk growth tracking\n";
echo "  ✓ Lebih cocok untuk planning dan target setting\n";
echo "  ✓ Menampung variasi aktivitas CS (partial/full)\n";
echo "  ✓ Lebih actionable untuk manajemen\n";
echo "\n";

echo "USULAN IMPLEMENTASI:\n";
echo "  1. Ganti forecasting dari 7-day window → monthly comparison\n";
echo "  2. Track: Month-over-Month (MoM) growth\n";
echo "  3. Breakdown: Total bulanan, avg daily dalam bulan, trend\n";
echo "  4. CS Insight: Aktif rate, partial rate, inactive rate dengan narasi coaching\n";
echo "  5. Prediksi: Target bulan depan based on 3-month trend\n";
echo "\n";

echo "STRUKTUR DATA BARU:\n";
echo "  - Current Month Performance\n";
echo "  - Month-over-Month Comparison (vs bulan lalu)\n";
echo "  - 3-Month Trend Analysis\n";
echo "  - CS Activity Rate (aktif/partial/inactive)\n";
echo "  - Next Month Target Projection\n";
echo "  - Coaching Insights (sopan, actionable)\n";
