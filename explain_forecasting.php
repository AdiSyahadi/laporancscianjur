<?php

// Script untuk menunjukkan data forecasting
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== PENJELASAN FORECASTING ANALYTICS ===\n\n";

echo "📊 DATA HISTORIS 7 HARI TERAKHIR:\n";
for($i = 6; $i >= 0; $i--) {
    $date = \Carbon\Carbon::now()->subDays($i)->format('Y-m-d');
    $total = DB::table('laporans')->whereDate('tanggal', $date)->sum('jml_perolehan');
    $dayName = \Carbon\Carbon::parse($date)->format('l');
    echo "   {$date} ({$dayName}): Rp " . number_format($total) . "\n";
}

echo "\n🔍 ANALISIS YANG DILAKUKAN:\n";
echo "   1. Hitung rata-rata 7 hari: Rp 6,002,839/hari\n";
echo "   2. Lihat trend: Naik/turun berapa persen?\n";
echo "   3. Analisis performa individual CS selama 7 hari\n";
echo "   4. Bandingkan efisiensi antar tim\n";

echo "\n📈 HASIL FORECASTING:\n";
echo "   - BUKAN data hari ini (yang masih kosong)\n";
echo "   - TAPI prediksi masa depan berdasarkan pola 7 hari\n";
echo "   - Contoh: 'Halim 107%' = average achievement 7 hari\n";
echo "   - 'Target naik 15-20%' = prediksi minggu depan\n";

echo "\n🎯 KESIMPULAN:\n";
echo "   Forecasting = PREDIKSI berdasarkan DATA HISTORIS\n";
echo "   Seperti: 'Minggu lalu hujan 5 hari, minggu depan kemungkinan hujan juga'\n";

// Test actual forecasting data
try {
    echo "\n=== TEST DATA FORECASTING ===\n";
    $service = new App\Services\ForecastingDataService();
    $data = $service->gatherForecastingData(7);
    
    echo "Total CS dalam 7 hari: " . $data['summary_metrics']['active_cs_count'] . "\n";
    echo "Rata-rata harian: Rp " . number_format($data['summary_metrics']['avg_daily_revenue']) . "\n";
    echo "Growth rate: " . $data['summary_metrics']['growth_rate'] . "%\n";
    
    echo "\nCS dengan data 7 hari:\n";
    foreach($data['cs_patterns']->take(3) as $cs) {
        echo "   - {$cs['nama_cs']}: {$cs['target_achievement']}% (average 7 hari)\n";
    }
    
} catch(Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}