<?php

// COMPREHENSIVE DATA AUDIT untuk FORECASTING
// Audit semua data yang tersedia untuk forecasting analysis

require_once 'bootstrap/app.php';

use Illuminate\Support\Facades\DB;

echo "=== COMPREHENSIVE DATA AUDIT untuk FORECASTING ===\n";
echo "Date: " . date('Y-m-d H:i:s') . "\n\n";

try {
    // 1. AUDIT TABEL UTAMA - laporans
    echo "1. TABEL LAPORANS (Main Data Source)\n";
    echo "======================================\n";
    
    $laporan_sample = DB::table('laporans')->limit(3)->get();
    if($laporan_sample->count() > 0) {
        echo "Available Fields:\n";
        foreach($laporan_sample->first() as $key => $value) {
            echo "- {$key}: " . (is_null($value) ? 'NULL' : $value) . "\n";
        }
        echo "\nTotal Records: " . DB::table('laporans')->count() . "\n";
    }
    
    // 2. DATE RANGE ANALYSIS
    echo "\n2. DATE RANGE ANALYSIS\n";
    echo "======================\n";
    
    $date_range = DB::table('laporans')
        ->select(
            DB::raw('MIN(tanggal) as earliest_date'),
            DB::raw('MAX(tanggal) as latest_date'),
            DB::raw('COUNT(DISTINCT tanggal) as unique_dates')
        )->first();
    
    echo "Earliest Date: {$date_range->earliest_date}\n";
    echo "Latest Date: {$date_range->latest_date}\n";
    echo "Unique Dates: {$date_range->unique_dates}\n";
    
    // Calculate days available for forecasting
    $start_date = new DateTime($date_range->earliest_date);
    $end_date = new DateTime($date_range->latest_date);
    $days_available = $end_date->diff($start_date)->days + 1;
    echo "Total Days Available: {$days_available} days\n";
    
    // 3. DAILY DATA DISTRIBUTION
    echo "\n3. DAILY DATA DISTRIBUTION\n";
    echo "==========================\n";
    
    $daily_stats = DB::table('laporans')
        ->select(
            'tanggal',
            DB::raw('COUNT(*) as total_records'),
            DB::raw('SUM(jml_perolehan) as daily_revenue'),
            DB::raw('COUNT(DISTINCT nama_cs) as active_cs'),
            DB::raw('COUNT(DISTINCT tim) as active_teams'),
            DB::raw('AVG(jml_perolehan) as avg_per_record')
        )
        ->groupBy('tanggal')
        ->orderBy('tanggal', 'desc')
        ->limit(7)
        ->get();
    
    foreach($daily_stats as $day) {
        echo "Date: {$day->tanggal}\n";
        echo "  Records: {$day->total_records}\n";
        echo "  Revenue: Rp " . number_format($day->daily_revenue) . "\n";
        echo "  Active CS: {$day->active_cs}\n";
        echo "  Active Teams: {$day->active_teams}\n";
        echo "  Avg/Record: Rp " . number_format($day->avg_per_record) . "\n\n";
    }
    
    // 4. CS PERFORMANCE PATTERNS
    echo "\n4. CS PERFORMANCE PATTERNS\n";
    echo "===========================\n";
    
    $cs_patterns = DB::table('laporans')
        ->select(
            'nama_cs',
            DB::raw('COUNT(DISTINCT tanggal) as active_days'),
            DB::raw('SUM(jml_perolehan) as total_revenue'),
            DB::raw('AVG(jml_perolehan) as avg_per_day'),
            DB::raw('MAX(jml_perolehan) as best_day'),
            DB::raw('MIN(jml_perolehan) as worst_day')
        )
        ->groupBy('nama_cs')
        ->having('active_days', '>=', 2)
        ->orderByDesc('total_revenue')
        ->limit(5)
        ->get();
    
    foreach($cs_patterns as $cs) {
        echo "CS: {$cs->nama_cs}\n";
        echo "  Active Days: {$cs->active_days}\n";
        echo "  Total Revenue: Rp " . number_format($cs->total_revenue) . "\n";
        echo "  Avg/Day: Rp " . number_format($cs->avg_per_day) . "\n";
        echo "  Best Day: Rp " . number_format($cs->best_day) . "\n";
        echo "  Consistency: " . round(($cs->avg_per_day / $cs->best_day) * 100, 1) . "%\n\n";
    }
    
    // 5. TEAM PERFORMANCE PATTERNS
    echo "\n5. TEAM PERFORMANCE PATTERNS\n";
    echo "=============================\n";
    
    $team_patterns = DB::table('laporans')
        ->select(
            'tim',
            DB::raw('COUNT(DISTINCT tanggal) as active_days'),
            DB::raw('COUNT(DISTINCT nama_cs) as team_size'),
            DB::raw('SUM(jml_perolehan) as total_revenue'),
            DB::raw('AVG(jml_perolehan) as avg_per_record')
        )
        ->groupBy('tim')
        ->orderByDesc('total_revenue')
        ->get();
    
    foreach($team_patterns as $team) {
        echo "Team: {$team->tim}\n";
        echo "  Active Days: {$team->active_days}\n";
        echo "  Team Size: {$team->team_size}\n";
        echo "  Total Revenue: Rp " . number_format($team->total_revenue) . "\n";
        echo "  Efficiency: Rp " . number_format($team->total_revenue / $team->team_size) . " per CS\n\n";
    }
    
    // 6. TIME PATTERN ANALYSIS (if waktu field exists)
    echo "\n6. TIME PATTERN ANALYSIS\n";
    echo "========================\n";
    
    $time_patterns = DB::table('laporans')
        ->select(
            DB::raw('HOUR(STR_TO_DATE(waktu, "%H:%i:%s")) as hour'),
            DB::raw('COUNT(*) as activity_count'),
            DB::raw('AVG(jml_perolehan) as avg_revenue'),
            DB::raw('SUM(jml_perolehan) as total_revenue')
        )
        ->where('waktu', '!=', '')
        ->whereNotNull('waktu')
        ->groupBy(DB::raw('HOUR(STR_TO_DATE(waktu, "%H:%i:%s"))'))
        ->orderBy('hour')
        ->get();
    
    if($time_patterns->count() > 0) {
        foreach($time_patterns as $hour) {
            echo "Hour {$hour->hour}:00 - Activity: {$hour->activity_count}, Avg Revenue: Rp " . number_format($hour->avg_revenue) . "\n";
        }
    } else {
        echo "No valid time data available\n";
    }
    
    // 7. PROGRAM/HASIL_DARI ANALYSIS
    echo "\n\n7. PROGRAM/HASIL_DARI ANALYSIS\n";
    echo "===============================\n";
    
    $program_patterns = DB::table('laporans')
        ->select(
            'hasil_dari',
            DB::raw('COUNT(*) as frequency'),
            DB::raw('AVG(jml_perolehan) as avg_revenue'),
            DB::raw('SUM(jml_perolehan) as total_revenue')
        )
        ->where('hasil_dari', '!=', '')
        ->whereNotNull('hasil_dari')
        ->groupBy('hasil_dari')
        ->orderByDesc('total_revenue')
        ->get();
    
    foreach($program_patterns as $program) {
        echo "Program: {$program->hasil_dari}\n";
        echo "  Frequency: {$program->frequency}\n";
        echo "  Avg Revenue: Rp " . number_format($program->avg_revenue) . "\n";
        echo "  Total: Rp " . number_format($program->total_revenue) . "\n\n";
    }
    
    // 8. FORECASTING DATA READINESS
    echo "\n8. FORECASTING DATA READINESS SUMMARY\n";
    echo "=====================================\n";
    
    $readiness = [
        'Historical Data' => $days_available >= 7 ? '✅ Available' : '❌ Insufficient',
        'CS Performance' => $cs_patterns->count() >= 3 ? '✅ Available' : '❌ Insufficient',
        'Team Data' => $team_patterns->count() >= 2 ? '✅ Available' : '❌ Insufficient',
        'Time Patterns' => $time_patterns->count() >= 5 ? '✅ Available' : '❌ Limited',
        'Program Data' => $program_patterns->count() >= 2 ? '✅ Available' : '❌ Limited'
    ];
    
    foreach($readiness as $aspect => $status) {
        echo "{$aspect}: {$status}\n";
    }
    
    // 9. RECOMMENDED FORECASTING FEATURES
    echo "\n9. RECOMMENDED FORECASTING FEATURES\n";
    echo "===================================\n";
    
    $features = [
        'Daily Revenue Trend' => $days_available >= 7 ? 'HIGH CONFIDENCE' : 'LOW CONFIDENCE',
        'CS Performance Prediction' => $cs_patterns->count() >= 3 ? 'MEDIUM CONFIDENCE' : 'LOW CONFIDENCE',
        'Team Efficiency Forecast' => $team_patterns->count() >= 2 ? 'MEDIUM CONFIDENCE' : 'LOW CONFIDENCE',
        'Optimal Time Slots' => $time_patterns->count() >= 5 ? 'HIGH CONFIDENCE' : 'NO DATA',
        'Program Effectiveness' => $program_patterns->count() >= 2 ? 'MEDIUM CONFIDENCE' : 'LIMITED'
    ];
    
    foreach($features as $feature => $confidence) {
        echo "{$feature}: {$confidence}\n";
    }
    
    echo "\n=== AUDIT COMPLETED ===\n";
    
} catch(Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

?>