<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "=== UJI ULANG SETELAH FIX BUG ===\n\n";

$startDate = Carbon::parse('2025-11-10');
$endDate = Carbon::parse('2025-11-14');

echo "Periode: " . $startDate->format('Y-m-d') . " to " . $endDate->format('Y-m-d') . " (5 hari kerja)\n\n";

// Query persis dari ForecastingDataService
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

// Hitung work_days_in_period
$workDays = $startDate->diffInDaysFiltered(function($date) {
    return $date->dayOfWeek != Carbon::SUNDAY;
}, $endDate) + 1;

// Mapping data dengan struktur yang sama seperti di ForecastingDataService
$csPatterns = $csData->map(function($cs) use ($workDays) {
    $dailyAverage = $cs->active_days > 0 ? $cs->total_revenue / $cs->active_days : 0;
    
    return [
        'nama_cs' => $cs->nama_cs,
        'tim' => $cs->tim,
        'active_days' => $cs->active_days,
        'total_revenue' => (float) $cs->total_revenue,
        'daily_avg' => (float) $dailyAverage,
        'work_days_in_period' => $workDays
    ];
});

echo "=== SIMULASI DATA YANG DIKIRIM KE GEMINI (AFTER FIX) ===\n\n";

$top7 = $csPatterns->take(7);

echo "TOP 7 CS PERFORMANCE:\n\n";

foreach($top7 as $index => $cs) {
    // FORMULA BARU (FIXED): Gunakan active_days
    $dailyPerformance = $cs['total_revenue'] / max($cs['active_days'], 1);
    
    echo ($index + 1) . ". " . $cs['nama_cs'] . " (" . $cs['tim'] . "): Rp " . number_format($dailyPerformance) . "/hari\n";
    echo "   Details:\n";
    echo "   - Total Revenue: Rp " . number_format($cs['total_revenue']) . "\n";
    echo "   - Active Days: " . $cs['active_days'] . " hari\n";
    echo "   - Work Days in Period: " . $cs['work_days_in_period'] . " hari\n";
    echo "   - Formula: Rp " . number_format($cs['total_revenue']) . " / " . $cs['active_days'] . " = Rp " . number_format($dailyPerformance) . "\n";
    echo "\n";
}

echo "\n=== VALIDASI SATU PER SATU ===\n\n";

$expectedData = [
    'Halim (CS Palestina)' => 632000,
    'Regina (Platform)' => 505032,
    'Rani (CS Tasikmalaya)' => 300000,
    'Salsa (CS Produk)' => 750000,
    'Lita (CS Cianjur Selatan)' => 233333,
    'Qomariah (CS Tangerang)' => 175000,
    'Rini (CS Bandung)' => 216667,
];

$allCorrect = true;

foreach($top7 as $index => $cs) {
    $dailyPerformance = $cs['total_revenue'] / max($cs['active_days'], 1);
    $csName = $cs['nama_cs'];
    
    echo ($index + 1) . ". " . $csName . "\n";
    echo "   Calculated: Rp " . number_format($dailyPerformance) . "/hari\n";
    
    if(isset($expectedData[$csName])) {
        $expected = $expectedData[$csName];
        $diff = abs($dailyPerformance - $expected);
        $isCorrect = $diff < 100; // Toleransi pembulatan
        
        echo "   Expected: Rp " . number_format($expected) . "/hari\n";
        echo "   Difference: Rp " . number_format($diff) . "\n";
        echo "   Status: " . ($isCorrect ? "✅ BENAR" : "❌ SALAH") . "\n";
        
        if(!$isCorrect) {
            $allCorrect = false;
        }
    }
    echo "\n";
}

echo "\n=== KESIMPULAN ===\n\n";

if($allCorrect) {
    echo "✅ SEMUA PERHITUNGAN BENAR!\n";
    echo "✅ Bug sudah diperbaiki dengan formula: total_revenue / active_days\n";
    echo "✅ Data yang akan dikirim ke Gemini AI sudah akurat\n";
} else {
    echo "❌ Masih ada perhitungan yang salah!\n";
    echo "⚠️ Perlu investigasi lebih lanjut\n";
}

echo "\n=== CONTOH KASUS REGINA (Platform) ===\n";
$regina = $csPatterns->firstWhere('nama_cs', 'Regina (Platform)');
if($regina) {
    echo "Total Revenue: Rp " . number_format($regina['total_revenue']) . "\n";
    echo "Active Days: " . $regina['active_days'] . " hari (dari " . $regina['work_days_in_period'] . " hari kerja)\n";
    echo "Formula LAMA (SALAH): Rp " . number_format($regina['total_revenue'] / $regina['work_days_in_period']) . "/hari\n";
    echo "Formula BARU (BENAR): Rp " . number_format($regina['total_revenue'] / $regina['active_days']) . "/hari\n";
    echo "Perbedaan: Rp " . number_format(($regina['total_revenue'] / $regina['active_days']) - ($regina['total_revenue'] / $regina['work_days_in_period'])) . "\n";
}

echo "\n=== CONTOH KASUS SALSA (CS Produk) ===\n";
$salsa = $csPatterns->firstWhere('nama_cs', 'Salsa (CS Produk)');
if($salsa) {
    echo "Total Revenue: Rp " . number_format($salsa['total_revenue']) . "\n";
    echo "Active Days: " . $salsa['active_days'] . " hari (dari " . $salsa['work_days_in_period'] . " hari kerja)\n";
    echo "Formula LAMA (SALAH): Rp " . number_format($salsa['total_revenue'] / $salsa['work_days_in_period']) . "/hari\n";
    echo "Formula BARU (BENAR): Rp " . number_format($salsa['total_revenue'] / $salsa['active_days']) . "/hari\n";
    echo "Perbedaan: Rp " . number_format(($salsa['total_revenue'] / $salsa['active_days']) - ($salsa['total_revenue'] / $salsa['work_days_in_period'])) . "\n";
}
