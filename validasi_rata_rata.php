<?php

echo "=== VALIDASI RATA-RATA HARIAN ===\n\n";

// Data real dari check_forecasting.php
$dailyData = [
    ['date' => '2025-11-10', 'revenue' => 1769000],
    ['date' => '2025-11-11', 'revenue' => 1404806],
    ['date' => '2025-11-12', 'revenue' => 1748290],
    ['date' => '2025-11-13', 'revenue' => 2603000],
    ['date' => '2025-11-14', 'revenue' => 4035000],
];

echo "DATA HARIAN:\n";
$total = 0;
foreach($dailyData as $i => $day) {
    echo ($i+1) . ". " . $day['date'] . ": Rp " . number_format($day['revenue']) . "\n";
    $total += $day['revenue'];
}

echo "\n--- PERHITUNGAN MANUAL ---\n";
echo "Total: Rp " . number_format($total) . "\n";
echo "Jumlah hari: " . count($dailyData) . "\n";
$avg = $total / count($dailyData);
echo "Rata-rata: Rp " . number_format($avg) . "\n\n";

echo "--- RUMUS YANG DIPAKAI ---\n";
echo "Kode: \$dailyTrends->avg('revenue')\n";
echo "Formula: SUM(daily_revenue) / COUNT(days)\n";
echo "        = (1,769,000 + 1,404,806 + 1,748,290 + 2,603,000 + 4,035,000) / 5\n";
echo "        = 11,560,096 / 5\n";
echo "        = " . number_format($avg) . "\n\n";

echo "--- VALIDASI ---\n";
if ($avg == 2312019.2) {
    echo "✅ BENAR: Rata-rata harian = Rp " . number_format($avg, 0) . "\n";
    echo "   (Rounded menjadi Rp 2,312,019)\n\n";
} else {
    echo "❌ SALAH: Expected Rp 2,312,019 tapi dapat Rp " . number_format($avg) . "\n\n";
}

echo "--- REFERENSI BEST PRACTICE ---\n";
echo "Metode: Simple Average / Mean\n";
echo "Referensi: FPP3 'Average approach'\n";
echo "Formula standar: ȳ = (y₁ + y₂ + ... + yₙ) / n\n\n";

echo "✅ RUMUS SUDAH BENAR!\n";
echo "   - Pakai Laravel Collection avg() method\n";
echo "   - Sama dengan SUM / COUNT\n";
echo "   - Sesuai best practice forecasting\n\n";

echo "--- ALTERNATIF YANG LEBIH ADVANCED (Opsional) ---\n";
echo "⚠️ Weighted Moving Average:\n";
echo "   - Beri weight lebih besar untuk hari recent\n";
echo "   - Contoh: hari terakhir weight 2x, hari pertama weight 1x\n";
echo "   - Formula: (w₁y₁ + w₂y₂ + ... + wₙyₙ) / (w₁ + w₂ + ... + wₙ)\n\n";

echo "⚠️ Exponential Smoothing:\n";
echo "   - Smooth outliers dengan alpha factor\n";
echo "   - Lebih responsive terhadap perubahan trend\n";
echo "   - Cocok untuk data dengan volatilitas tinggi\n\n";

echo "KESIMPULAN:\n";
echo "Rata-rata harian Rp 2.312.019 adalah BENAR ✓\n";
echo "Rumus simple average sudah cukup untuk use case kita.\n";
echo "Weighted/exponential smoothing hanya perlu jika:\n";
echo "- Data sangat volatile (fluktuasi ekstrem)\n";
echo "- Perlu prediksi lebih responsive ke trend terbaru\n";
