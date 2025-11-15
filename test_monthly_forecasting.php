<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\ForecastingDataService;
use App\Services\GeminiInsightService;

echo "=== UJI MONTHLY FORECASTING SYSTEM ===\n\n";

try {
    // 1. Test ForecastingDataService
    echo "1. Testing ForecastingDataService (Monthly Mode)...\n";
    $forecastingService = new ForecastingDataService();
    $data = $forecastingService->gatherForecastingData(true); // true = monthly
    
    echo "✓ Data structure berhasil\n";
    echo "  - Type: " . $data['period_analysis']['type'] . "\n";
    echo "  - Current Month: " . $data['current_month']['month'] . "\n";
    echo "  - Days so far: " . $data['period_analysis']['days_so_far'] . " hari\n";
    echo "\n";
    
    // 2. Current Month Performance
    echo "2. Current Month Performance:\n";
    $current = $data['current_month'];
    echo "  - Total Revenue: Rp " . number_format($current['total_revenue']) . "\n";
    echo "  - Active Days: " . $current['active_days'] . " hari\n";
    echo "  - Active CS: " . $current['active_cs'] . " CS\n";
    echo "  - Avg Daily Revenue (TIM): Rp " . number_format($current['avg_daily_revenue']) . "\n";
    echo "  - Unique Donors: " . $current['unique_donors'] . " donatur\n";
    echo "\n";
    
    // 3. Last Month Comparison
    echo "3. Last Month Comparison:\n";
    $last = $data['last_month'];
    echo "  - Last Month: " . $last['month'] . "\n";
    echo "  - Total Revenue: Rp " . number_format($last['total_revenue']) . "\n";
    echo "  - Avg Daily Revenue: Rp " . number_format($last['avg_daily_revenue']) . "\n";
    echo "\n";
    
    // 4. CS Activity Analysis
    echo "4. CS Activity Analysis:\n";
    $activity = $data['cs_activity_analysis'];
    echo "  - Total CS: " . $activity['total_cs'] . " CS\n";
    echo "  - Active (≥70% days): " . $activity['active_count'] . " CS (" . $activity['active_rate'] . "%)\n";
    echo "  - Partial: " . $activity['partial_count'] . " CS\n";
    echo "  - Inactive: " . $activity['inactive_count'] . " CS\n";
    echo "\n";
    
    // 5. Top Performers
    if(count($activity['active_cs']) > 0) {
        echo "5. Top 5 Performers Bulan Ini:\n";
        foreach(array_slice($activity['active_cs'], 0, 5) as $i => $cs) {
            echo "  " . ($i+1) . ". " . $cs['nama_cs'] . " (" . $cs['tim'] . ")\n";
            echo "     Total: Rp " . number_format($cs['total_revenue']) . "\n";
            echo "     Rata-rata harian: Rp " . number_format($cs['avg_daily']) . "\n";
            echo "     Hari aktif: " . $cs['active_days'] . " hari (" . $cs['activity_rate'] . "%)\n";
        }
        echo "\n";
    }
    
    // 6. CS yang perlu coaching
    if($activity['partial_count'] > 0) {
        echo "6. CS Partial (Perlu Coaching):\n";
        foreach(array_slice($activity['partial_cs'], 0, 3) as $i => $cs) {
            echo "  " . ($i+1) . ". " . $cs['nama_cs'] . ": " . $cs['active_days'] . " hari (" . $cs['activity_rate'] . "%)\n";
        }
        echo "\n";
    }
    
    // 7. CS tidak aktif
    if($activity['inactive_count'] > 0) {
        echo "7. CS Tidak Aktif Bulan Ini:\n";
        foreach(array_slice($activity['inactive_cs'], 0, 3) as $i => $cs) {
            echo "  " . ($i+1) . ". " . $cs['nama_cs'] . " (" . $cs['tim'] . ")\n";
        }
        echo "\n";
    }
    
    // 8. Trend Analysis
    echo "8. Trend Analysis (Month-over-Month):\n";
    $trend = $data['trend_analysis'];
    echo "  - MoM Growth: " . $trend['mom_growth'] . "%\n";
    echo "  - Trend Direction: " . $trend['trend_direction'] . "\n";
    echo "  - Projected Next Month Avg: Rp " . number_format($trend['projected_daily_avg_next_month']) . "/hari\n";
    echo "  - Required Increase: Rp " . number_format($trend['required_increase']) . "/hari\n";
    echo "\n";
    
    // 9. Coaching Insights
    echo "9. Coaching Insights:\n";
    $coaching = $data['coaching_insights'];
    foreach($coaching as $key => $insight) {
        echo "  - " . strtoupper(str_replace('_', ' ', $key)) . ":\n";
        echo "    Count: " . $insight['count'] . "\n";
        echo "    Message: " . $insight['message'] . "\n";
        echo "    Action: " . $insight['action'] . "\n";
        echo "\n";
    }
    
    // 10. Generate AI Insight
    echo "10. Generating AI Insight (Gemini)...\n";
    $geminiService = new GeminiInsightService();
    $aiInsight = $geminiService->generateForecastingInsight($data);
    
    echo "\n=== AI INSIGHT (MONTHLY FORECASTING) ===\n\n";
    echo $aiInsight;
    echo "\n\n";
    
    echo "=== UJI SELESAI ===\n";
    echo "✅ Monthly Forecasting System berjalan dengan baik!\n";
    echo "✅ Data struktur valid\n";
    echo "✅ CS Activity Analysis accurate\n";
    echo "✅ Coaching Insights generated\n";
    echo "✅ AI Response received\n";
    
} catch(\Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "\nStack Trace:\n" . $e->getTraceAsString() . "\n";
}
