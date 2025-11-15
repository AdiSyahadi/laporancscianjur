<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "=== AUDIT PERHITUNGAN CS DATA ===\n\n";

$startDate = Carbon::parse('2025-11-10');
$endDate = Carbon::parse('2025-11-14');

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
        DB::raw('MIN(jml_perolehan) as worst_day'),
        DB::raw('COALESCE(target_harian_cs.target_harian, 0) as target'),
        DB::raw('SUM(jml_perolehan) / COUNT(DISTINCT tanggal) as avg_daily_performance'),
        DB::raw('STDDEV(jml_perolehan) as performance_variance')
    )
    ->whereBetween('laporans.tanggal', [$startDate, $endDate])
    ->groupBy('laporans.nama_cs', 'laporans.tim', 'target_harian_cs.target_harian')
    ->orderByDesc('total_revenue')
    ->get();

// Hitung work_days_in_period seperti di ForecastingDataService
$workDays = $startDate->diffInDaysFiltered(function($date) {
    return $date->dayOfWeek != Carbon::SUNDAY;
}, $endDate) + 1;

echo "Total hari kerja dalam periode: " . $workDays . " hari\n\n";

echo "=== TOP 7 CS - AUDIT PERHITUNGAN ===\n\n";

foreach($csData->take(7) as $index => $cs) {
    echo "==== " . ($index + 1) . ". " . $cs->nama_cs . " (" . $cs->tim . ") ====\n";
    echo "Total Revenue: Rp " . number_format($cs->total_revenue) . "\n";
    echo "Active Days: " . $cs->active_days . " hari\n";
    echo "Work Days in Period: " . $workDays . " hari\n";
    echo "\n";
    
    // Method 1: BENAR - Dibagi active_days (hari CS aktif)
    $method1 = $cs->total_revenue / $cs->active_days;
    echo "✅ METHOD 1 (BENAR): total_revenue / active_days\n";
    echo "   = Rp " . number_format($cs->total_revenue) . " / " . $cs->active_days . "\n";
    echo "   = Rp " . number_format($method1) . "/hari\n";
    echo "\n";
    
    // Method 2: SALAH - Dibagi work_days_in_period (total hari kerja periode)
    $method2 = $cs->total_revenue / max($workDays, 1);
    echo "❌ METHOD 2 (SALAH): total_revenue / work_days_in_period\n";
    echo "   = Rp " . number_format($cs->total_revenue) . " / " . $workDays . "\n";
    echo "   = Rp " . number_format($method2) . "/hari\n";
    echo "\n";
    
    // Method dari database (AVG jml_perolehan per laporan)
    echo "📊 DATABASE AVG (per laporan): Rp " . number_format($cs->daily_avg) . "\n";
    echo "\n";
    
    // avg_daily_performance dari query (sama dengan method 1)
    echo "🔍 avg_daily_performance (query): Rp " . number_format($cs->avg_daily_performance) . "\n";
    echo "\n";
    
    echo "KESIMPULAN:\n";
    echo "- Method 1 (active_days): Rp " . number_format($method1) . " ✅ BENAR\n";
    echo "- Method 2 (work_days_in_period): Rp " . number_format($method2) . " ❌ SALAH\n";
    echo "- Perbedaan: Rp " . number_format(abs($method1 - $method2)) . "\n";
    echo "\n";
    
    if($cs->nama_cs == 'Regina (Platform)') {
        echo "⚠️ REGINA CASE:\n";
        echo "  Active 3 hari dari 5 hari kerja\n";
        echo "  Method 1: Rp 1,515,096 / 3 = Rp 505,032 ✅\n";
        echo "  Method 2: Rp 1,515,096 / 5 = Rp 303,019 ❌ (Yang AI kirim!)\n";
        echo "\n";
    }
    
    echo "===========================================\n\n";
}

echo "\n=== KESIMPULAN AUDIT ===\n";
echo "BUG DITEMUKAN di GeminiInsightService.php line 662:\n";
echo "❌ SALAH: \$dailyPerformance = \$cs['total_revenue'] / max(\$cs['work_days_in_period'], 1);\n";
echo "✅ BENAR: \$dailyPerformance = \$cs['total_revenue'] / max(\$cs['active_days'], 1);\n";
echo "\n";
echo "DAMPAK:\n";
echo "- CS yang tidak aktif setiap hari akan muncul lebih rendah dari seharusnya\n";
echo "- Regina seharusnya Rp 505,032/hari, tapi AI kirim Rp 303,019/hari\n";
echo "- Salsa seharusnya Rp 750,000/hari, tapi AI kirim Rp 150,000/hari (aktif 1 dari 5 hari)\n";
echo "\nSOLUSI: Ganti 'work_days_in_period' dengan 'active_days'\n";
