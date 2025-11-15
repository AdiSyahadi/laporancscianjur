<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "=== ANALISIS TARGET PER CS & TIM ===\n\n";

$today = Carbon::today();

// Gabung data target dengan performa hari ini
$csData = DB::table('target_harian_cs')
    ->leftJoin('laporans', function($join) use ($today) {
        $join->on('target_harian_cs.nama_cs', '=', 'laporans.nama_cs')
             ->whereDate('laporans.tanggal', $today);
    })
    ->select(
        'target_harian_cs.nama_cs',
        'target_harian_cs.target_harian',
        DB::raw('COALESCE(SUM(laporans.jml_perolehan), 0) as total_perolehan'),
        DB::raw('MAX(laporans.tim) as tim')
    )
    ->groupBy('target_harian_cs.nama_cs', 'target_harian_cs.target_harian')
    ->orderByDesc('total_perolehan')
    ->get();

$totalTarget = 0;
$totalDonasi = 0;
$csAktif = 0;

echo "CS NAME                          | TIM        | TARGET         | DONASI         | PROGRESS\n";
echo str_repeat("=", 100) . "\n";

foreach ($csData as $cs) {
    $totalTarget += $cs->target_harian;
    $totalDonasi += $cs->total_perolehan;
    
    $progress = $cs->target_harian > 0 
        ? round(($cs->total_perolehan / $cs->target_harian) * 100, 1) 
        : 0;
    
    $status = $cs->total_perolehan > 0 ? "AKTIF" : "-";
    if ($cs->total_perolehan > 0) $csAktif++;
    
    $tim = $cs->tim ?? '-';
    
    printf(
        "%-30s | %-10s | Rp %12s | Rp %12s | %6s%%  %s\n",
        substr($cs->nama_cs, 0, 30),
        substr($tim, 0, 10),
        number_format($cs->target_harian, 0, ',', '.'),
        number_format($cs->total_perolehan, 0, ',', '.'),
        $progress,
        $status
    );
}

echo str_repeat("=", 100) . "\n";
printf(
    "%-30s | %-10s | Rp %12s | Rp %12s | %6s%%\n",
    "TOTAL",
    "",
    number_format($totalTarget, 0, ',', '.'),
    number_format($totalDonasi, 0, ',', '.'),
    $totalTarget > 0 ? round(($totalDonasi / $totalTarget) * 100, 1) : 0
);

echo "\n=== RINGKASAN ===\n";
echo "Total CS Terdaftar: " . $csData->count() . " CS\n";
echo "CS Aktif Hari Ini: {$csAktif} CS\n";
echo "Total Target (semua CS): Rp " . number_format($totalTarget, 0, ',', '.') . "\n";
echo "Total Donasi Hari Ini: Rp " . number_format($totalDonasi, 0, ',', '.') . "\n";
echo "Target Progress: " . ($totalTarget > 0 ? round(($totalDonasi / $totalTarget) * 100, 1) : 0) . "%\n";

// Breakdown per tim
echo "\n=== BREAKDOWN PER TIM ===\n";
$timData = DB::table('target_harian_cs')
    ->leftJoin('laporans', function($join) use ($today) {
        $join->on('target_harian_cs.nama_cs', '=', 'laporans.nama_cs')
             ->whereDate('laporans.tanggal', $today);
    })
    ->select(
        DB::raw('COALESCE(laporans.tim, "TIDAK ADA TIM") as tim'),
        DB::raw('COUNT(DISTINCT target_harian_cs.nama_cs) as jumlah_cs'),
        DB::raw('SUM(target_harian_cs.target_harian) as total_target'),
        DB::raw('COALESCE(SUM(laporans.jml_perolehan), 0) as total_donasi')
    )
    ->groupBy('tim')
    ->orderByDesc('total_donasi')
    ->get();

foreach ($timData as $tim) {
    $progress = $tim->total_target > 0 
        ? round(($tim->total_donasi / $tim->total_target) * 100, 1) 
        : 0;
    
    echo "\nTim: " . ($tim->tim ?? 'TIDAK ADA TIM') . "\n";
    echo "  Jumlah CS: {$tim->jumlah_cs}\n";
    echo "  Target: Rp " . number_format($tim->total_target, 0, ',', '.') . "\n";
    echo "  Donasi: Rp " . number_format($tim->total_donasi, 0, ',', '.') . "\n";
    echo "  Progress: {$progress}%\n";
}
