<?php

echo "=== MANUAL CACHE CLEAR & SMART INSIGHTS TEST ===\n\n";

// Hapus semua file cache jika ada
$cacheFiles = glob('bootstrap/cache/*.php');
foreach ($cacheFiles as $file) {
    if (unlink($file)) {
        echo "✅ Deleted: $file\n";
    }
}

// Hapus Laravel cache files
if (is_dir('storage/framework/cache/data')) {
    $cacheData = glob('storage/framework/cache/data/*');
    foreach ($cacheData as $file) {
        if (is_file($file) && unlink($file)) {
            echo "✅ Deleted cache: $file\n";
        }
    }
}

echo "\n🔄 Cache cleared. Testing Smart Insights now...\n\n";

// Test request ke dashboard
$url = 'http://localhost:8000/';
$context = stream_context_create([
    'http' => [
        'timeout' => 15,
        'method' => 'GET',
        'header' => "Cache-Control: no-cache\r\n"
    ]
]);

try {
    $response = file_get_contents($url, false, $context);
    
    if ($response) {
        // Extract Smart Insights content
        preg_match('/<p class="ai-insight-text">(.*?)<\/p>/', $response, $matches);
        
        if (isset($matches[1])) {
            $smartInsight = html_entity_decode(strip_tags($matches[1]));
            
            echo "📝 SMART INSIGHTS CURRENT CONTENT:\n";
            echo "=" . str_repeat("=", 60) . "\n";
            echo $smartInsight . "\n";
            echo "=" . str_repeat("=", 60) . "\n\n";
            
            // Analisis response
            if (strpos($smartInsight, 'Smart insights tidak dapat dimuat') !== false) {
                echo "❌ MASIH ERROR MESSAGE\n";
                echo "💡 Kemungkinan penyebab:\n";
                echo "   - Cache Laravel masih aktif\n";
                echo "   - Gemini API rate limiting\n";
                echo "   - Connection timeout\n";
                echo "   - API key issue\n\n";
                
                echo "🔧 Solusi yang bisa dicoba:\n";
                echo "   1. Tunggu 5-10 menit untuk rate limit reset\n";
                echo "   2. Restart PHP/Laravel server\n";
                echo "   3. Check .env GEMINI_API_KEY\n";
                echo "   4. Manual refresh dashboard beberapa kali\n";
            } elseif (strpos($smartInsight, 'Operasional hari ini') !== false || 
                     strpos($smartInsight, 'performa') !== false ||
                     strpos($smartInsight, 'CS') !== false) {
                echo "🎉 PURE GEMINI AI RESPONSE DETECTED!\n";
                echo "✅ Smart Insights berhasil menggunakan AI\n";
            } else {
                echo "🤔 RESPONSE TIDAK JELAS - Manual check needed\n";
            }
        } else {
            echo "❌ Tidak bisa extract Smart Insights content\n";
        }
    } else {
        echo "❌ Gagal load dashboard\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== TEST COMPLETED ===\n";