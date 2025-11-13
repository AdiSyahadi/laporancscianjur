<?php

// Bootstrap Laravel
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

// Set up application
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

echo "=== TESTING PURE GEMINI AI FORECASTING ===\n\n";

try {
    $forecasting = new App\Services\ForecastingDataService();
    $gemini = new App\Services\GeminiInsightService();
    
    echo "1. Getting forecasting data...\n";
    $data = $forecasting->gatherForecastingData();
    
    echo "Summary metrics available: " . (isset($data['summary_metrics']) ? 'YES' : 'NO') . "\n";
    if (isset($data['summary_metrics'])) {
        echo "   - Avg daily revenue: Rp " . number_format($data['summary_metrics']['avg_daily_revenue']) . "\n";
        echo "   - Growth rate: " . $data['summary_metrics']['growth_rate'] . "%\n";
    }
    
    echo "\n2. Calling PURE GEMINI AI (check logs!)...\n";
    $insight = $gemini->generateForecastingInsight($data);
    
    echo "\n3. PURE GEMINI AI RESULT:\n";
    echo "=========================\n";
    echo $insight;
    echo "\n=========================\n\n";
    
    echo "4. Check storage/logs/laravel.log untuk konfirmasi API call!\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}