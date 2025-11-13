<?php

require_once 'vendor/autoload.php';

use App\Services\GeminiInsightService;

// Load environment
if (file_exists('.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
}

echo "=== TESTING SMART INSIGHTS PURE GEMINI AI ===\n\n";

$geminiService = new GeminiInsightService();

// Data test untuk smart insights
$testData = [
    'total_donasi' => 1500000,
    'jumlah_aktivitas' => 25,
    'cs_aktif' => 8,
    'target_progress' => 75,
    'dominant_tim' => 'AB BARAT',
    'dominant_tim_percentage' => 65,
    'dominant_tim_revenue' => 975000,
    'revenue_concentration_risk' => 'Medium',
    'team_efficiency' => 187500,
    'trend_persentase' => 15.5,
    'best_channel' => 'WhatsApp',
    'conversion_rate' => 12.3,
    'peak_hour' => 14
];

echo "📊 Data yang dikirim ke Gemini AI:\n";
echo "- Total Donasi: Rp " . number_format($testData['total_donasi']) . "\n";
echo "- CS Aktif: {$testData['cs_aktif']} orang\n"; 
echo "- Target Progress: {$testData['target_progress']}%\n";
echo "- Tim Dominan: {$testData['dominant_tim']}\n";
echo "- Team Efficiency: Rp " . number_format($testData['team_efficiency']) . "\n\n";

echo "🤖 Memanggil Gemini AI untuk Smart Insights...\n\n";

try {
    $insight = $geminiService->generateInsight($testData);
    
    echo "✅ SMART INSIGHTS PURE GEMINI AI RESPONSE:\n";
    echo "=" . str_repeat("=", 60) . "\n";
    echo $insight . "\n";
    echo "=" . str_repeat("=", 60) . "\n\n";
    
    // Verifikasi apakah ini pure AI response atau template
    if (strpos($insight, 'Status operasional:') === 0) {
        echo "❌ MASIH TEMPLATE FALLBACK!\n";
    } elseif (strpos($insight, 'Smart insights') !== false && strpos($insight, 'tidak tersedia') !== false) {
        echo "⚠️ API ERROR - Gemini tidak merespons\n";
    } else {
        echo "🎉 PURE GEMINI AI RESPONSE CONFIRMED!\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== TEST COMPLETED ===\n";