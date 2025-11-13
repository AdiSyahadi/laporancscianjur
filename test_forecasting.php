<?php

// Test script untuk debug forecasting service
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    echo "Testing ForecastingDataService...\n";
    
    $service = new App\Services\ForecastingDataService();
    $data = $service->gatherForecastingData(7);
    
    echo "✓ Data gathered successfully!\n";
    echo "Summary Metrics:\n";
    print_r($data['summary_metrics']);
    
    echo "\nDaily Trends Count: " . count($data['daily_trends']) . "\n";
    echo "CS Patterns Count: " . count($data['cs_patterns']) . "\n";
    
    // Test GeminiInsightService
    echo "\nTesting GeminiInsightService...\n";
    $geminiService = new App\Services\GeminiInsightService();
    $forecast_insight = $geminiService->generateForecastingInsight($data);
    
    echo "✓ Forecasting insight generated!\n";
    echo "Insight: " . $forecast_insight . "\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}