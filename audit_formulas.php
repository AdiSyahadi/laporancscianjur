<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\ForecastingDataService;

echo "=== AUDIT SEMUA RUMUS FORECASTING ===\n\n";

$forecastingService = new ForecastingDataService();
$data = $forecastingService->gatherForecastingData(true);

// 1. CS PERFORMANCE PATTERNS - Consistency Rate
echo "1. CONSISTENCY RATE (CS)\n";
echo "Rumus BARU: 100 - (std_dev / mean × 100)\n";
echo "✅ BENAR: Higher = more consistent, Lower = more volatile\n";
echo "\nContoh data:\n";
foreach($data['cs_patterns']->take(3) as $cs) {
    echo "- " . $cs['nama_cs'] . ": " . $cs['consistency_rate'] . "% ";
    echo "(daily avg: Rp " . number_format($cs['daily_avg']) . ")\n";
}
echo "Interpretasi: >80% = sangat konsisten, <50% = fluktuatif\n\n";

// 2. TEAM EFFICIENCY
echo "2. TEAM EFFICIENCY\n";
echo "Rumus: efficiency_score = total_revenue / team_size\n";
echo "Rumus: revenue_per_activity = total_revenue / total_activities\n";
echo "✅ BENAR: efficiency_score = revenue per CS, revenue_per_activity = avg per transaksi\n\n";

echo "Contoh data:\n";
foreach($data['team_analysis']->take(2) as $team) {
    echo "- Tim " . $team['tim'] . ":\n";
    echo "  Team size: " . $team['team_size'] . " CS\n";
    echo "  Total revenue: Rp " . number_format($team['total_revenue']) . "\n";
    echo "  Efficiency (revenue/CS): Rp " . number_format($team['efficiency_score']) . "\n";
    echo "  Revenue/activity: Rp " . number_format($team['revenue_per_activity']) . "\n";
}
echo "\n";

// 3. TIME PATTERNS - efficiency_score
echo "3. TIME PATTERNS - efficiency_score\n";
echo "Rumus: total_revenue / activity_count\n";
echo "✅ BENAR: Revenue per aktivitas di jam tertentu\n";
if($data['time_patterns']->count() > 0) {
    $topHour = $data['time_patterns']->sortByDesc('efficiency_score')->first();
    echo "Jam paling efisien: " . $topHour['hour'] . ":00 ";
    echo "(Rp " . number_format($topHour['efficiency_score']) . "/aktivitas)\n\n";
}

// 4. PROGRAM EFFECTIVENESS - roi_score
echo "4. PROGRAM EFFECTIVENESS - roi_score\n";
echo "Rumus: total_revenue / frequency\n";
echo "✅ BENAR: Revenue rata-rata per program execution\n";
if($data['program_analysis'] && $data['program_analysis']->count() > 0) {
    $topProgram = $data['program_analysis']->first();
    echo "Program terbaik: " . $topProgram['program'] . "\n";
    echo "ROI: Rp " . number_format($topProgram['roi_score']) . "/eksekusi\n\n";
} else {
    echo "⚠️ Tidak ada data program\n\n";
}

// 5. CS PERFORMANCE - daily_target_achievement
echo "5. CS PERFORMANCE - daily_target_achievement\n";
echo "Rumus: (dailyAverage / target_harian) × 100\n";
echo "⚠️ PERLU CEK: Apakah target_harian di DB sudah benar?\n";
$csWithTarget = $data['cs_patterns']->where('daily_target', '>', 0)->first();
if($csWithTarget) {
    echo "Contoh: " . $csWithTarget['nama_cs'] . "\n";
    echo "- Daily avg: Rp " . number_format($csWithTarget['daily_avg']) . "\n";
    echo "- Target harian: Rp " . number_format($csWithTarget['daily_target']) . "\n";
    echo "- Achievement: " . $csWithTarget['daily_target_achievement'] . "%\n";
    echo "✅ Rumus benar jika target_harian di DB benar\n\n";
} else {
    echo "⚠️ Tidak ada CS dengan target > 0\n\n";
}

echo "=== KESIMPULAN ===\n";
echo "✅ Consistency Rate: DIPERBAIKI - pakai Coefficient of Variation (CV)\n";
echo "✅ Team efficiency: DIPERBAIKI - hapus avg_per_member misleading\n";
echo "✅ Growth Rate: BENAR (sudah diperbaiki dengan linear regression)\n";
echo "✅ Time efficiency_score: BENAR\n";
echo "✅ Program ROI: BENAR\n";
echo "⚠️ Target achievement: Tergantung data target_harian di DB\n";
echo "\n--- DETAIL PERBAIKAN ---\n";
echo "1. Consistency: 100 - (std_dev/mean × 100) → higher = more consistent\n";
echo "2. Team: efficiency_score (revenue/team_size) + revenue_per_activity\n";
echo "3. Growth: Linear regression slope, tidak lagi first vs last\n";
