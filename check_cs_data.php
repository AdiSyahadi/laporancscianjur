<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

$forecasting = new App\Services\ForecastingDataService();
$data = $forecasting->gatherForecastingData();

echo "=== ANALISIS JUMLAH CS ===\n";
echo "Total CS patterns tersedia: " . $data['cs_patterns']->count() . "\n";
echo "Yang dikirim ke Gemini: 3 CS (take(3))\n\n";

echo "=== SEMUA CS PATTERNS (TOP 10) ===\n";
foreach($data['cs_patterns']->take(10) as $cs) {
    echo "- " . $cs['nama_cs'] . " (" . $cs['tim'] . "): ";
    echo "Rp " . number_format($cs['total_revenue']) . " ";
    echo "(rata-rata: Rp " . number_format($cs['daily_avg']) . "/hari)\n";
}

if($data['cs_patterns']->count() > 10) {
    echo "... dan " . ($data['cs_patterns']->count() - 10) . " CS lainnya\n";
}