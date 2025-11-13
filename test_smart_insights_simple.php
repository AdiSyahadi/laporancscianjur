<?php

// Simple test untuk Smart Insights
echo "=== TESTING SMART INSIGHTS PURE GEMINI AI ===\n\n";

// Simulasi HTTP request ke dashboard
echo "🔄 Testing Smart Insights via dashboard...\n\n";

// Cek apakah server running
$contextOptions = [
    "http" => [
        "timeout" => 10,
        "method" => "GET"
    ]
];

$context = stream_context_create($contextOptions);

try {
    echo "📡 Mengirim request ke localhost:8000...\n";
    
    $response = file_get_contents("http://localhost:8000/", false, $context);
    
    if ($response) {
        // Cari bagian smart insights
        if (strpos($response, 'Smart Insights') !== false) {
            echo "✅ Smart Insights section ditemukan di dashboard\n\n";
            
            // Extract insight text
            preg_match('/<p class="ai-insight-text">(.*?)<\/p>/', $response, $matches);
            
            if (isset($matches[1])) {
                $insightText = html_entity_decode(strip_tags($matches[1]));
                
                echo "📝 SMART INSIGHTS CONTENT:\n";
                echo "=" . str_repeat("=", 60) . "\n";
                echo $insightText . "\n";
                echo "=" . str_repeat("=", 60) . "\n\n";
                
                // Analisis response
                if (strpos($insightText, 'Operasional belum dimulai') !== false) {
                    echo "❌ MASIH TEMPLATE - Ini default message untuk no data\n";
                } elseif (strpos($insightText, 'Status operasional:') === 0) {
                    echo "❌ MASIH TEMPLATE FALLBACK\n";
                } elseif (strpos($insightText, 'Smart insights') !== false && strpos($insightText, 'tidak tersedia') !== false) {
                    echo "⚠️ API ERROR - Gemini tidak merespons\n";
                } else {
                    echo "🤔 KEMUNGKINAN PURE AI - Perlu verifikasi manual\n";
                }
                
            } else {
                echo "❌ Tidak bisa extract insight text\n";
            }
            
        } else {
            echo "❌ Smart Insights section tidak ditemukan\n";
        }
    } else {
        echo "❌ Tidak bisa mengakses dashboard\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== TEST COMPLETED ===\n";
echo "💡 Tip: Refresh dashboard beberapa kali untuk trigger AI call\n";