<?php

echo "=== PERBANDINGAN RUMUS GROWTH RATE ===\n\n";

// Data real dari database
$days = [
    ['date' => '2025-11-10 (Senin)', 'revenue' => 1769000],
    ['date' => '2025-11-11 (Selasa)', 'revenue' => 1404806],
    ['date' => '2025-11-12 (Rabu)', 'revenue' => 1748290],
    ['date' => '2025-11-13 (Kamis)', 'revenue' => 2603000],
    ['date' => '2025-11-14 (Jumat)', 'revenue' => 4035000],
];

echo "DATA HARIAN:\n";
foreach($days as $i => $day) {
    echo ($i+1) . ". " . $day['date'] . ": Rp " . number_format($day['revenue']) . "\n";
}
echo "\n";

// RUMUS LAMA (First vs Last)
$firstDay = $days[0]['revenue'];
$lastDay = $days[4]['revenue'];
$oldGrowth = (($lastDay - $firstDay) / $firstDay) * 100;

echo "--- RUMUS LAMA (First vs Last) ---\n";
echo "First: Rp " . number_format($firstDay) . "\n";
echo "Last: Rp " . number_format($lastDay) . "\n";
echo "Growth: " . number_format($oldGrowth, 1) . "%\n";
echo "❌ MASALAH: Ignore hari Selasa (turun), Rabu, Kamis\n\n";

// RUMUS BARU (Linear Regression)
$n = count($days);
$sumX = 0;
$sumY = 0;
$sumXY = 0;
$sumX2 = 0;

foreach($days as $index => $day) {
    $x = $index;
    $y = $day['revenue'];
    
    $sumX += $x;
    $sumY += $y;
    $sumXY += $x * $y;
    $sumX2 += $x * $x;
}

$slope = (($n * $sumXY) - ($sumX * $sumY)) / (($n * $sumX2) - ($sumX * $sumX));
$intercept = ($sumY - ($slope * $sumX)) / $n;

$midPoint = ($n - 1) / 2;
$baseline = $slope * $midPoint + $intercept;
$dailyGrowthRate = ($slope / $baseline) * 100;
$totalGrowthRate = $dailyGrowthRate * ($n - 1);

echo "--- RUMUS BARU (Linear Regression) ---\n";
echo "Slope: Rp " . number_format($slope) . "/hari\n";
echo "Baseline (mid-point): Rp " . number_format($baseline) . "\n";
echo "Daily growth rate: " . number_format($dailyGrowthRate, 2) . "%/hari\n";
echo "Total growth rate (4 hari): " . number_format($totalGrowthRate, 1) . "%\n";
echo "✓ AKURAT: Melihat seluruh trend, tidak terpengaruh 1 hari saja\n\n";

// RUMUS FALLBACK (Average First Half vs Second Half)
$firstHalfAvg = ($days[0]['revenue'] + $days[1]['revenue']) / 2;
$secondHalfAvg = ($days[2]['revenue'] + $days[3]['revenue'] + $days[4]['revenue']) / 3;
$avgGrowth = (($secondHalfAvg - $firstHalfAvg) / $firstHalfAvg) * 100;

echo "--- RUMUS FALLBACK (Average Comparison) ---\n";
echo "First half avg (2 hari): Rp " . number_format($firstHalfAvg) . "\n";
echo "Second half avg (3 hari): Rp " . number_format($secondHalfAvg) . "\n";
echo "Growth: " . number_format($avgGrowth, 1) . "%\n";
echo "✓ LEBIH BAIK: Lebih stabil dari first vs last\n\n";

echo "=== KESIMPULAN ===\n";
echo "Rumus LAMA: " . number_format($oldGrowth, 1) . "% ❌ (menyesatkan)\n";
echo "Rumus BARU: " . number_format($totalGrowthRate, 1) . "% ✓ (akurat)\n";
echo "Rumus FALLBACK: " . number_format($avgGrowth, 1) . "% ✓ (alternatif)\n";
