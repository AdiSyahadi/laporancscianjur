<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Services\GeminiInsightService;
use App\Services\ForecastingDataService;

class HomeController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Data performa CS untuk hari ini - JOIN dengan target dan cs_blocks untuk status
        $csPerformances = DB::table('laporans')
            ->leftJoin('target_harian_cs', 'laporans.nama_cs', '=', 'target_harian_cs.nama_cs')
            ->leftJoin('cs_blocks', function($join) use ($today) {
                $join->on(DB::raw('laporans.nama_cs COLLATE utf8mb4_unicode_ci'), '=', DB::raw('cs_blocks.nama_cs COLLATE utf8mb4_unicode_ci'))
                     ->where('cs_blocks.status', '=', 'Diblokir');
            })
            ->select(
                'laporans.nama_cs',
                DB::raw('COALESCE(target_harian_cs.tim, laporans.tim) as tim'),  // Prioritas tim dari target
                DB::raw('MIN(laporans.id) as id'),
                DB::raw('COALESCE(SUM(laporans.jml_perolehan), 0) as total_perolehan'),
                DB::raw("
                    COUNT(
                        CASE 
                            WHEN laporans.jml_perolehan IS NOT NULL 
                                 AND (laporans.no_hp IS NOT NULL )
                            THEN 1 
                        END
                    ) as jumlah_donasi
                "),
                DB::raw('COALESCE(SUM(laporans.jml_database), 0) as jml_database'),
                'target_harian_cs.target_harian',
                DB::raw('CASE WHEN cs_blocks.id IS NOT NULL THEN 1 ELSE 0 END as is_blocked')  // Status blocked
            )
            ->whereDate('laporans.tanggal', $today)
            ->groupBy('laporans.nama_cs', 'target_harian_cs.tim', 'laporans.tim', 'target_harian_cs.target_harian', 'cs_blocks.id')
            ->orderByDesc('total_perolehan')
            ->limit(25)
            ->get();

        // Statistik global berdasarkan data hari ini
        $total_donasi = DB::table('laporans')
            ->whereDate('tanggal', $today)
            ->sum('jml_perolehan');

        $jumlah_donatur = DB::table('laporans')
            ->whereDate('tanggal', $today)
            ->count(DB::raw('DISTINCT no_hp'));

        $jumlah_csAktif = $csPerformances->count();

        $jumlah_donasi = DB::table('laporans')
            ->whereDate('tanggal', $today)
            ->count();

        // ADDITIVE: Calculate trend percentage dengan data kemarin
        $yesterday = $today->copy()->subDay();
        $yesterday_total = DB::table('laporans')
            ->whereDate('tanggal', $yesterday)
            ->sum('jml_perolehan');

        $trend_percentage = 0;
        if($yesterday_total > 0) {
            $trend_percentage = round((($total_donasi - $yesterday_total) / $yesterday_total) * 100, 1);
        }

        // ADDITIVE: Calculate average donasi
        $average_donasi = $jumlah_donasi > 0 ? ($total_donasi / $jumlah_donasi) : 0;

        // ADDITIVE: Top performer
        $top_cs = $csPerformances->first();

        // ADDITIVE: CS above target count
        $cs_above_target = $csPerformances->filter(function($cs) {
            return $cs->target_harian > 0 && $cs->total_perolehan >= $cs->target_harian;
        })->count();
        
        // Target harian keseluruhan - SEMUA CS (bukan hanya yang aktif)
        $total_target_harian = 0;
        try {
            // PERBAIKAN: Hitung target SEMUA CS, bukan hanya yang aktif
            // Ini lebih realistis karena target tim adalah tanggung jawab bersama
            $total_target_harian = DB::table('target_harian_cs')->sum('target_harian');
        } catch (\Exception $e) {
            // Log error tapi jangan crash app
            \Log::info('Table target_harian_cs not found, using default values');
            $total_target_harian = 0;
        }
        
        $target_progress = $total_target_harian > 0 
            ? round(($total_donasi / $total_target_harian) * 100, 1) 
            : 0;

        // ADDITIVE: Generate AI Insight menggunakan enhanced data analysis
        $geminiService = new GeminiInsightService();
        $ai_insight = '';
        
        try {
            // Prepare context data untuk AI
            $contextData = [
                'total_cs' => $jumlah_csAktif,
                'total_revenue' => $total_donasi,
                'total_donors' => $jumlah_donatur,
                'trend' => $trend_percentage,
                'top_performer' => $top_cs ? $top_cs->nama_cs : null,
                'cs_above_target' => $cs_above_target,
                'target_progress' => $target_progress
            ];
            
            $ai_insight = $geminiService->generateInsight($contextData);
        } catch (\Exception $e) {
            // Fallback jika Gemini service error
            if($total_donasi == 0) {
                $ai_insight = "Operasional belum dimulai - tidak ada aktivitas CS tercatat. Sistem siap untuk monitoring performa tim ketika aktivitas fundraising dimulai.";
            } else {
                $ai_insight = "Status operasional: {$jumlah_csAktif} CS aktif dengan perolehan Rp " . number_format($total_donasi) . " dari {$jumlah_donatur} aktivitas. Monitoring distribusi performa dan resource allocation diperlukan untuk optimasi operasional.";
            }
        }

        // ADDITIVE: Generate Forecasting Insights (MONTHLY MODE)
        $forecasting_insight = '';
        $forecasting_summary = [];
        try {
            $forecastingService = new ForecastingDataService();
            $forecastingData = $forecastingService->gatherForecastingData(true); // true = monthly mode
            $forecasting_insight = $geminiService->generateForecastingInsight($forecastingData);
            
            // Extract summary data untuk display di card (MONTHLY)
            if(isset($forecastingData['current_month'])) {
                // Monthly mode
                $currentMonth = $forecastingData['current_month'];
                $trendAnalysis = $forecastingData['trend_analysis'];
                
                $forecasting_summary = [
                    'total_cs_monthly' => $currentMonth['active_cs'],
                    'avg_daily_monthly' => $currentMonth['avg_daily_revenue'], 
                    'mom_growth' => $trendAnalysis['mom_growth'],
                    'trend_direction' => $trendAnalysis['trend_direction'],
                    'active_rate' => $forecastingData['cs_activity_analysis']['active_rate']
                ];
            } else {
                // Legacy weekly mode fallback
                $forecasting_summary = [
                    'total_cs_7day' => $forecastingData['summary_metrics']['active_cs_count'],
                    'avg_daily_7day' => $forecastingData['summary_metrics']['avg_daily_revenue'], 
                    'growth_7day' => $forecastingData['summary_metrics']['growth_rate'],
                    'confidence_level' => 85
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Forecasting error: ' . $e->getMessage());
            $forecasting_insight = "Sedang mengumpulkan data historis untuk analisis prediktif. Insights forecasting akan tersedia setelah minimal 7 hari data operasional.";
            $forecasting_summary = [
                'total_cs_monthly' => $jumlah_csAktif,
                'avg_daily_7day' => 0,
                'growth_7day' => 0,
                'confidence_level' => 0
            ];
        }

        return view('index', compact(
            'csPerformances',
            'total_donasi',
            'jumlah_donatur',
            'jumlah_csAktif',
            'jumlah_donasi',
            // ADDITIVE: Tambah insight data tanpa hapus yang lama
            'trend_percentage',
            'average_donasi',
            'top_cs',
            'cs_above_target',
            'target_progress',
            'total_target_harian',
            // ADDITIVE: AI-generated insight
            'ai_insight',
            // ADDITIVE: Forecasting insights
            'forecasting_insight',
            // ADDITIVE: Forecasting summary data
            'forecasting_summary'
        ));
    }

    public function chatbot()
    {
        $today = Carbon::today();

        // Get same data as index for AI assistant
        $total_donasi = DB::table('laporans')
            ->whereDate('tanggal', $today)
            ->sum('jml_perolehan');

        $jumlah_donatur = DB::table('laporans')
            ->whereDate('tanggal', $today)
            ->count(DB::raw('DISTINCT no_hp'));

        $jumlah_csAktif = DB::table('laporans')
            ->whereDate('tanggal', $today)
            ->distinct('nama_cs')
            ->count('nama_cs');

        $jumlah_donasi = DB::table('laporans')
            ->whereDate('tanggal', $today)
            ->whereNotNull('no_hp')
            ->whereNotNull('jml_perolehan')
            ->count();

        return view('chatbot', compact(
            'total_donasi',
            'jumlah_donatur',
            'jumlah_csAktif',
            'jumlah_donasi'
        ));
    }
}
