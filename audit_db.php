<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== AUDIT DATABASE STRUKTUR ===\n\n";

// 1. Cek struktur tabel laporans
echo "1. STRUKTUR TABEL LAPORANS:\n";
try {
    $columns = DB::select('DESCRIBE laporans');
    foreach($columns as $col) {
        echo "   - {$col->Field} ({$col->Type})\n";
    }
} catch(Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

// 2. Cek data tim yang ada
echo "\n2. DATA TIM YANG ADA:\n";
try {
    $tims = DB::table('laporans')->select('tim')->distinct()->whereNotNull('tim')->get();
    foreach($tims as $tim) {
        echo "   - {$tim->tim}\n";
    }
} catch(Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

// 3. Cek data CS hari ini  
echo "\n3. CS AKTIF HARI INI:\n";
try {
    $css = DB::table('laporans')
        ->select('nama_cs', 'tim', DB::raw('COUNT(*) as activities'), DB::raw('SUM(jml_perolehan) as total'))
        ->whereDate('tanggal', date('Y-m-d'))
        ->groupBy('nama_cs', 'tim')
        ->orderByDesc('total')
        ->get();
    
    foreach($css as $cs) {
        echo "   - CS: {$cs->nama_cs} | Tim: " . ($cs->tim ?? 'NULL') . " | Activities: {$cs->activities} | Total: Rp " . number_format($cs->total) . "\n";
    }
} catch(Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

// 4. Cek program yang ada (FIXED: hasil_dari field)
echo "\n4. PROGRAM AKTIF HARI INI (dari kolom hasil_dari):\n";
try {
    $programs = DB::table('laporans')
        ->select('hasil_dari as program', DB::raw('COUNT(*) as freq'), DB::raw('SUM(jml_perolehan) as revenue'))
        ->whereDate('tanggal', date('Y-m-d'))
        ->whereNotNull('hasil_dari')
        ->where('hasil_dari', '!=', '')
        ->groupBy('hasil_dari')
        ->orderByDesc('revenue')
        ->get();
    
    foreach($programs as $prog) {
        echo "   - Program: {$prog->program} | Freq: {$prog->freq} | Revenue: Rp " . number_format($prog->revenue) . "\n";
    }
    
    if ($programs->count() == 0) {
        echo "   - Tidak ada data program untuk hari ini\n";
    }
} catch(Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

// 5. Total hari ini vs kemarin
echo "\n5. PERBANDINGAN HARIAN:\n";
try {
    $today = DB::table('laporans')->whereDate('tanggal', date('Y-m-d'))->sum('jml_perolehan');
    $yesterday = DB::table('laporans')->whereDate('tanggal', date('Y-m-d', strtotime('-1 day')))->sum('jml_perolehan');
    
    echo "   - Hari ini: Rp " . number_format($today) . "\n";
    echo "   - Kemarin: Rp " . number_format($yesterday) . "\n";
    echo "   - Trend: " . ($yesterday > 0 ? round((($today - $yesterday) / $yesterday) * 100, 2) : 0) . "%\n";
} catch(Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n=== AUDIT SELESAI ===\n";