<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "=== DEBUG TOP PERFORMERS CALCULATION ===\n\n";

$today = Carbon::today();
$startDate = $today->copy()->startOfMonth();
$endDate = $today;

echo "Periode: " . $startDate->format('Y-m-d') . " to " . $endDate->format('Y-m-d') . "\n\n";

// Query dari getCSActivityAnalysis
$totalDays = $startDate->diffInDays($endDate) + 1;
$threshold_active = (int)($totalDays * 0.7);

echo "Total Days: " . $totalDays . " hari\n";
echo "Threshold Active (70%): " . $threshold_active . " hari\n\n";

$csActivity = DB::table('laporans')
    ->select(
        'nama_cs',
        'tim',
        DB::raw('COUNT(DISTINCT tanggal) as active_days'),
        DB::raw('SUM(jml_perolehan) as total_revenue'),
        DB::raw('MAX(tanggal) as last_active'),
        DB::raw('AVG(jml_perolehan) as avg_per_day')
    )
    ->whereBetween('tanggal', [$startDate, $endDate])
    ->groupBy('nama_cs', 'tim')
    ->get();

echo "=== TOP 5 BY TOTAL REVENUE ===\n\n";

$sorted = $csActivity->sortByDesc('total_revenue')->take(5);

foreach($sorted as $i => $cs) {
    echo ($i+1) . ". " . $cs->nama_cs . " (" . $cs->tim . ")\n";
    echo "   Total Revenue: Rp " . number_format($cs->total_revenue) . "\n";
    echo "   Active Days: " . $cs->active_days . " hari\n";
    echo "   AVG(jml_perolehan) dari DB: Rp " . number_format($cs->avg_per_day) . "\n";
    
    // Cara 1: Manual calculation (BENAR)
    $manual_avg = $cs->total_revenue / $cs->active_days;
    echo "   Manual: total / active_days = Rp " . number_format($manual_avg) . "\n";
    
    // Cara 2: Yang di code (avg_per_day field)
    $code_avg = $cs->avg_per_day;
    echo "   Code (avg_per_day): Rp " . number_format($code_avg) . "\n";
    
    echo "\n";
}

echo "=== ANALISIS PERBEDAAN ===\n\n";

$halim = $csActivity->firstWhere('nama_cs', 'Halim (CS Palestina)');
if($halim) {
    echo "HALIM (CS Palestina):\n";
    echo "  Total: Rp " . number_format($halim->total_revenue) . "\n";
    echo "  Active Days: " . $halim->active_days . " hari\n";
    echo "  Manual: " . number_format($halim->total_revenue / $halim->active_days) . "/hari\n";
    echo "  avg_per_day (DB AVG): " . number_format($halim->avg_per_day) . "/hari\n";
    
    // Cek detail per hari
    $details = DB::table('laporans')
        ->where('nama_cs', 'Halim (CS Palestina)')
        ->whereBetween('tanggal', [$startDate, $endDate])
        ->select('tanggal', 'jml_perolehan')
        ->orderBy('tanggal')
        ->get();
    
    echo "\n  Detail per hari:\n";
    $count = 0;
    $sum = 0;
    foreach($details as $d) {
        echo "    " . Carbon::parse($d->tanggal)->format('d M') . ": Rp " . number_format($d->jml_perolehan) . "\n";
        $sum += $d->jml_perolehan;
        $count++;
    }
    echo "  Total laporan: " . $count . " records\n";
    echo "  Sum: Rp " . number_format($sum) . "\n";
    echo "  AVG: Rp " . number_format($sum / $count) . " (per laporan)\n";
    echo "  Unique Days: " . $details->unique('tanggal')->count() . " hari\n";
    
    echo "\n  PROBLEM:\n";
    echo "  - AVG(jml_perolehan) = rata-rata PER LAPORAN, bukan per HARI\n";
    echo "  - Jika ada multiple laporan per hari, AVG jadi lebih kecil\n";
    echo "  - SOLUSI: Harus gunakan SUM/COUNT(DISTINCT tanggal)\n";
}

echo "\n=== KESIMPULAN ===\n";
echo "BUG DITEMUKAN di getCSActivityAnalysis():\n";
echo "  ❌ SALAH: 'avg_per_day' = AVG(jml_perolehan) → rata-rata per laporan\n";
echo "  ✅ BENAR: avg_daily = total_revenue / active_days → rata-rata per hari\n";
echo "\nCode menggunakan 'avg_per_day' yang salah!\n";
echo "Field 'avg_daily' sudah benar tapi tidak digunakan untuk prompt AI\n";
