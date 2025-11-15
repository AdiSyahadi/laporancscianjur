<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

echo "=== VALIDASI DATA FORECASTING ===\n";

// Periode minggu kerja (Senin-Sabtu)
$today = Carbon::today();
$startOfWeek = $today->copy()->startOfWeek(Carbon::MONDAY);
$endOfWeek = $today->copy()->startOfWeek(Carbon::MONDAY)->addDays(5);

if ($today->dayOfWeek == Carbon::SUNDAY) {
    $startOfWeek = $startOfWeek->subWeek();
    $endOfWeek = $endOfWeek->subWeek();
} else {
    $endOfWeek = min($today, $endOfWeek);
}

echo "Today: " . $today->format('Y-m-d (l)') . "\n";
echo "Start: " . $startOfWeek->format('Y-m-d (l)') . "\n";
echo "End: " . $endOfWeek->format('Y-m-d (l)') . "\n";
$days = $startOfWeek->diffInDays($endOfWeek) + 1;
echo "Total days: $days hari\n\n";

// Query daily revenue
echo "--- DAILY REVENUE ---\n";
$dailyData = DB::table('laporans')
    ->select(DB::raw('tanggal, SUM(jml_perolehan) as revenue'))
    ->whereBetween('tanggal', [$startOfWeek, $endOfWeek])
    ->groupBy('tanggal')
    ->orderBy('tanggal')
    ->get();

$total = 0;
foreach($dailyData as $day) {
    echo $day->tanggal . ": Rp " . number_format($day->revenue) . "\n";
    $total += $day->revenue;
}
$avg = $dailyData->count() > 0 ? $total / $dailyData->count() : 0;
echo "Total: Rp " . number_format($total) . "\n";
echo "Rata-rata: Rp " . number_format($avg) . "\n\n";

// Query CS aktif
echo "--- CS AKTIF ---\n";
$csData = DB::table('laporans')
    ->select('nama_cs', DB::raw('SUM(jml_perolehan) as total, AVG(jml_perolehan) as rata'))
    ->whereBetween('tanggal', [$startOfWeek, $endOfWeek])
    ->groupBy('nama_cs')
    ->orderByDesc('total')
    ->get();

echo "Total CS: " . $csData->count() . "\n";
foreach($csData->take(7) as $i => $cs) {
    echo ($i+1) . ". " . $cs->nama_cs . ": Rp " . number_format($cs->total) . " (avg: Rp " . number_format($cs->rata) . ")\n";
}
echo "\n";

// Growth rate
if($dailyData->count() >= 2) {
    $first = $dailyData->first()->revenue;
    $last = $dailyData->last()->revenue;
    $growth = $first > 0 ? (($last - $first) / $first) * 100 : 0;
    echo "--- GROWTH ---\n";
    echo "First day: Rp " . number_format($first) . "\n";
    echo "Last day: Rp " . number_format($last) . "\n";
    echo "Growth: " . number_format($growth, 1) . "%\n";
}
