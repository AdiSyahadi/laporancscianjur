<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== AUDIT PROGRAM DATA (FIXED) ===\n\n";

// Cek data program di kolom hasil_dari 
echo "PROGRAM DATA DARI KOLOM 'hasil_dari':\n";
try {
    $programs = DB::table('laporans')
        ->select('hasil_dari as program', DB::raw('COUNT(*) as freq'), DB::raw('SUM(jml_perolehan) as revenue'))
        ->whereDate('tanggal', date('Y-m-d'))
        ->whereNotNull('hasil_dari')
        ->where('hasil_dari', '!=', '')
        ->groupBy('hasil_dari')
        ->orderByDesc('revenue')
        ->get();
    
    echo "Total program ditemukan: " . $programs->count() . "\n\n";
    
    foreach($programs as $prog) {
        echo "   - Program: {$prog->program} | Freq: {$prog->freq} | Revenue: Rp " . number_format($prog->revenue) . "\n";
    }
    
    if ($programs->count() == 0) {
        echo "   TIDAK ADA DATA PROGRAM di kolom hasil_dari untuk hari ini!\n";
        
        // Cek sample data hasil_dari untuk debugging
        echo "\n   SAMPLE DATA hasil_dari (semua tanggal):\n";
        $samples = DB::table('laporans')
            ->select('hasil_dari', 'tanggal')
            ->whereNotNull('hasil_dari')
            ->where('hasil_dari', '!=', '')
            ->limit(10)
            ->get();
            
        foreach($samples as $sample) {
            echo "   - hasil_dari: '{$sample->hasil_dari}' | tanggal: {$sample->tanggal}\n";
        }
    }
    
} catch(Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n=== AUDIT PROGRAM SELESAI ===\n";