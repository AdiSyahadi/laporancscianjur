<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\ForecastingDataService;

echo "=== TEST FORECASTING SERVICE DENGAN RUMUS BARU ===\n\n";

$forecastingService = new ForecastingDataService();
$data = $forecastingService->gatherForecastingData(true);

echo "PERIOD ANALYSIS:\n";
echo "- Start: " . $data['period_analysis']['start_date'] . "\n";
echo "- End: " . $data['period_analysis']['end_date'] . "\n";
echo "- Total days: " . $data['period_analysis']['total_days'] . "\n";
echo "- Period type: " . $data['period_analysis']['period_type'] . "\n\n";

echo "SUMMARY METRICS:\n";
echo "- Total Revenue: Rp " . number_format($data['summary_metrics']['total_revenue']) . "\n";
echo "- Avg Daily Revenue: Rp " . number_format($data['summary_metrics']['avg_daily_revenue']) . "\n";
echo "- Growth Rate: " . $data['summary_metrics']['growth_rate'] . "%\n";
echo "- Active CS Count: " . $data['summary_metrics']['active_cs_count'] . "\n";
echo "- Best Performing CS: " . $data['summary_metrics']['best_performing_cs'] . "\n\n";

echo "DAILY TRENDS:\n";
foreach($data['daily_trends'] as $day) {
    echo $day['date'] . " (" . $day['day_name_id'] . "): Rp " . number_format($day['revenue']) . "\n";
}
echo "\n";

echo "TOP 5 CS:\n";
foreach($data['cs_patterns']->take(5) as $i => $cs) {
    echo ($i+1) . ". " . $cs['nama_cs'] . " (" . $cs['tim'] . "): Rp " . number_format($cs['total_revenue']) . "\n";
}
