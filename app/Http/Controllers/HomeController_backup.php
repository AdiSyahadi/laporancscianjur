<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Services\GeminiInsightService;

class HomeController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Data performa CS untuk hari ini
        $csPerformances = DB::table('laporans')
            ->leftJoin('target_harian_cs', 'laporans.nama_cs', '=', 'target_harian_cs.nama_cs')
            ->select(

                'laporans.nama_cs',
                'laporans.tim',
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
                'target_harian_cs.target_harian'
            )
            ->whereDate('laporans.tanggal', $today)
            ->groupBy('laporans.nama_cs', 'laporans.tim', 'target_harian_cs.target_harian')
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

        $jumlah_csAktif = DB::table('laporans')
            ->whereDate('tanggal', $today)
            ->count(DB::raw('DISTINCT nama_cs'));

        $jumlah_donasi = DB::table('laporans')
            ->whereDate('tanggal', $today)
            ->whereNotNull('jml_perolehan')
            ->where(function ($query) {
                $query->whereNotNull('no_hp');
            })
            ->count();

        // ADDITIVE: Data untuk insight cards - tidak menghapus logic lama
        $yesterday = Carbon::yesterday();
        
        // Insight 1: Trend comparison dengan kemarin
        $total_donasi_kemarin = DB::table('laporans')
            ->whereDate('tanggal', $yesterday)
            ->sum('jml_perolehan');
        
        $trend_percentage = $total_donasi_kemarin > 0 
            ? round((($total_donasi - $total_donasi_kemarin) / $total_donasi_kemarin) * 100, 1)
            : 0;
        
        $average_donasi = $jumlah_donasi > 0 ? round($total_donasi / $jumlah_donasi) : 0;
        
        // Insight 2: Top performer CS
        $top_cs = $csPerformances->first();
        $cs_above_target = $csPerformances->filter(function($cs) {
            return $cs->target_harian > 0 && $cs->total_perolehan >= $cs->target_harian;
        })->count();
        
        // Target harian keseluruhan - SAFETY CHECK untuk table target_harian_cs
        $total_target_harian = 0;
        try {
            $total_target_harian = DB::table('target_harian_cs')
                ->whereIn('nama_cs', $csPerformances->pluck('nama_cs'))
                ->sum('target_harian');
        } catch (\Exception $e) {
            // Log error tapi jangan crash app
            \Log::info('Table target_harian_cs not found, using default values');
            $total_target_harian = 0;
        }
        
        $target_progress = $total_target_harian > 0 
            ? round(($total_donasi / $total_target_harian) * 100, 1) 
            : 0;

        // ADDITIVE: Generate AI Insight menggunakan enhanced data analysis
        $ai_insight = null;
        try {
            // ADDITIVE: Kumpulkan data mendalam untuk analysis
            $detailed_data = $this->gatherDetailedAnalytics($today, $yesterday, $csPerformances);
            
            $geminiService = new GeminiInsightService();
            $ai_insight = $geminiService->generateInsight($detailed_data);
        } catch (\Exception $e) {
            // Professional fallback untuk CRM internal
            \Log::error('HomeController AI Insight Error: ' . $e->getMessage());
            
            if ($jumlah_csAktif == 0 || $total_donasi == 0) {
                $ai_insight = "Operasional belum dimulai - tidak ada aktivitas CS tercatat. Sistem siap untuk monitoring performa tim ketika aktivitas fundraising dimulai.";
            } else {
                $ai_insight = "Status operasional: {$jumlah_csAktif} CS aktif dengan perolehan Rp " . number_format($total_donasi) . " dari {$jumlah_donatur} aktivitas. Monitoring distribusi performa dan resource allocation diperlukan untuk optimasi operasional.";
            }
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
            // ADDITIVE: Weekly forecasting data untuk card terpisah
            'weekly_data',
            'weekly_revenue_avg', 
            'weekly_growth_rate',
            'next_day_projection',
            'trend_direction',
            'best_day_this_week',
            'worst_day_this_week'
        ));
    }

    // FIXED: Strategic Business Analytics berdasarkan REAL DATA STRUCTURE
    private function gatherDetailedAnalytics($today, $yesterday, $csPerformances)
    {
        // 1. TIM PERFORMANCE ANALYSIS (Real Structure)
        $tim_performance = DB::table('laporans')
            ->select(
                'tim',
                DB::raw('COUNT(DISTINCT nama_cs) as cs_count'),
                DB::raw('SUM(jml_perolehan) as tim_revenue'),
                DB::raw('COUNT(*) as total_activities'),
                DB::raw('AVG(jml_perolehan) as avg_per_activity'),
                DB::raw('COUNT(CASE WHEN jml_perolehan > 0 THEN 1 END) as productive_activities')
            )
            ->whereDate('tanggal', $today)
            ->whereNotNull('tim')
            ->where('tim', '!=', '')
            ->groupBy('tim')
            ->orderByDesc('tim_revenue')
            ->get();

        // 2. CS PERFORMANCE DEEP ANALYSIS (Real Data)
        $cs_detailed_performance = DB::table('laporans')
            ->select(
                'nama_cs',
                'tim',
                DB::raw('COUNT(*) as total_activities'),
                DB::raw('SUM(jml_perolehan) as total_revenue'),
                DB::raw('AVG(jml_perolehan) as avg_per_activity'),
                DB::raw('COUNT(CASE WHEN jml_perolehan > 0 THEN 1 END) as successful_activities'),
                DB::raw('MAX(jml_perolehan) as biggest_donation'),
                DB::raw('SUM(jml_database) as total_database_worked')
            )
            ->whereDate('tanggal', $today)
            ->groupBy('nama_cs', 'tim')
            ->orderByDesc('total_revenue')
            ->get();

        // 3. PROGRAM ANALYSIS (FIXED: Real field adalah 'hasil_dari')
        $program_analysis = DB::table('laporans')
            ->select(
                'hasil_dari as program_name',
                DB::raw('COUNT(*) as frequency'),
                DB::raw('SUM(jml_perolehan) as total_revenue'),
                DB::raw('AVG(jml_perolehan) as avg_donation'),
                DB::raw('COUNT(CASE WHEN jml_perolehan > 0 THEN 1 END) as successful_activities')
            )
            ->whereDate('tanggal', $today)
            ->whereNotNull('hasil_dari')
            ->where('hasil_dari', '!=', '')
            ->groupBy('hasil_dari')
            ->orderByDesc('total_revenue')
            ->get();

        // 6. FORECASTING DATA (untuk prediksi dan card terpisah)
        $current_hour = (int)date('H');
        $working_hours_total = 8; // 9-17
        $working_hours_elapsed = max(1, $current_hour - 9);
        $working_hours_remaining = max(0, 17 - $current_hour);
        
        $today_total = DB::table('laporans')->whereDate('tanggal', $today)->sum('jml_perolehan');
        $hourly_average = $working_hours_elapsed > 0 ? $today_total / $working_hours_elapsed : 0;
        
        // 7. WEEKLY TREND ANALYSIS (7 hari untuk forecasting)
        $weekly_data = DB::table('laporans')
            ->select(
                DB::raw('DATE(tanggal) as date'),
                DB::raw('SUM(jml_perolehan) as daily_total'),
                DB::raw('COUNT(*) as daily_activities'),
                DB::raw('COUNT(DISTINCT nama_cs) as active_cs_count'),
                DB::raw('AVG(jml_perolehan) as avg_per_activity')
            )
            ->where('tanggal', '>=', now()->subDays(6)->format('Y-m-d'))
            ->groupBy(DB::raw('DATE(tanggal)'))
            ->orderBy('date')
            ->get();
            
        // Calculate weekly trends
        $weekly_revenue_avg = $weekly_data->avg('daily_total');
        $weekly_activity_avg = $weekly_data->avg('daily_activities');
        $weekly_cs_avg = $weekly_data->avg('active_cs_count');
        
        // Growth rate calculation (last 3 days vs previous 3 days)
        $recent_days = $weekly_data->slice(-3); // 3 hari terakhir
        $previous_days = $weekly_data->slice(-6, 3); // 3 hari sebelumnya
        
        $recent_avg = $recent_days->avg('daily_total');
        $previous_avg = $previous_days->avg('daily_total');
        $weekly_growth_rate = $previous_avg > 0 ? round((($recent_avg - $previous_avg) / $previous_avg) * 100, 1) : 0;
        
        // Forecasting next day based on weekly trend
        $next_day_projection = $recent_avg > 0 ? round($recent_avg * (1 + ($weekly_growth_rate / 100))) : $weekly_revenue_avg;
        
        // 5. COMPARISON METRICS (Yesterday vs Today)
        $yesterday_total = DB::table('laporans')->whereDate('tanggal', $yesterday)->sum('jml_perolehan');
        $yesterday_activities = DB::table('laporans')->whereDate('tanggal', $yesterday)->count();
        $yesterday_cs_count = DB::table('laporans')->whereDate('tanggal', $yesterday)->distinct('nama_cs')->count();
        
        $today_activities = DB::table('laporans')->whereDate('tanggal', $today)->count();
        $today_cs_count = $cs_detailed_performance->count();

        // 6. CRITICAL PERFORMANCE INDICATORS
        $zero_performers = $cs_detailed_performance->where('total_revenue', 0)->count();
        $top_performer = $cs_detailed_performance->first();
        $dominant_tim = $tim_performance->first();
        $tim_revenue_percentage = $today_total > 0 ? round(($dominant_tim->tim_revenue / $today_total) * 100, 1) : 0;

        $tim_revenue_percentage = $today_total > 0 ? round(($dominant_tim->tim_revenue / $today_total) * 100, 1) : 0;

        // COMPILE REAL STRATEGIC DATA
        return [
            // Basic Metrics
            'total_donasi' => $today_total,
            'jumlah_aktivitas' => $today_activities,
            'cs_aktif' => $today_cs_count,
            
            // TIM PERFORMANCE (Real Data)
            'dominant_tim' => $dominant_tim->tim ?? 'Tidak ada',
            'dominant_tim_revenue' => $dominant_tim->tim_revenue ?? 0,
            'dominant_tim_percentage' => $tim_revenue_percentage,
            'tim_count' => $tim_performance->count(),
            'tim_performance_data' => $tim_performance,
            
            // CS PERFORMANCE (Critical Insights)  
            'zero_performers' => $zero_performers,
            'productive_cs' => $cs_detailed_performance->where('total_revenue', '>', 0)->count(),
            'top_performer' => $top_performer,
            'top_performer_name' => $top_performer->nama_cs ?? 'Tidak ada',
            'top_performer_revenue' => $top_performer->total_revenue ?? 0,
            'top_performer_tim' => $top_performer->tim ?? 'Tidak ada',
            'avg_revenue_per_cs' => $today_cs_count > 0 ? round($today_total / $today_cs_count) : 0,
            
            // PROGRAM PERFORMANCE (FIXED: Field hasil_dari)
            'top_program' => $program_analysis->first()->program_name ?? 'Tidak ada program',
            'top_program_revenue' => $program_analysis->first()->total_revenue ?? 0,
            'program_diversity' => $program_analysis->count(),
            'program_analysis_data' => $program_analysis,
            
            // FORECASTING (Real Business Logic)
            'hours_remaining' => $working_hours_remaining,
            'hourly_average' => round($hourly_average),
            'projected_eod_total' => $working_hours_remaining > 0 ? 
                round($today_total + ($hourly_average * $working_hours_remaining)) : $today_total,
            'target_achievability' => $csPerformances->sum('target_harian') > 0 ? 
                round(($today_total / $csPerformances->sum('target_harian')) * 100, 1) : 0,
            
            // DAY-TO-DAY TRENDS (Meaningful)
            'revenue_trend_percentage' => $yesterday_total > 0 ? 
                round((($today_total - $yesterday_total) / $yesterday_total) * 100, 1) : 0,
            'activity_trend_percentage' => $yesterday_activities > 0 ? 
                round((($today_activities - $yesterday_activities) / $yesterday_activities) * 100, 1) : 0,
            'cs_participation_trend' => $yesterday_cs_count > 0 ? 
                round((($today_cs_count - $yesterday_cs_count) / $yesterday_cs_count) * 100, 1) : 0,
                
            // CRITICAL BUSINESS METRICS
            'revenue_concentration_risk' => $tim_revenue_percentage > 70 ? 'HIGH' : ($tim_revenue_percentage > 50 ? 'MEDIUM' : 'LOW'),
            'team_efficiency' => $dominant_tim ? round($dominant_tim->tim_revenue / $dominant_tim->cs_count) : 0,
            'performance_gap' => $top_performer && $today_cs_count > 1 ? 
                round(($top_performer->total_revenue / ($today_total / $today_cs_count)) * 100, 1) : 0,
                
            // TARGET ANALYSIS
            'target_progress' => $csPerformances->sum('target_harian') > 0 ? 
                round(($today_total / $csPerformances->sum('target_harian')) * 100, 1) : 0,
            'cs_above_target' => $csPerformances->filter(function($cs) {
                return $cs->target_harian > 0 && $cs->total_perolehan >= $cs->target_harian;
            })->count(),
            
            // WEEKLY FORECASTING DATA (untuk card terpisah)
            'weekly_data' => $weekly_data,
            'weekly_revenue_avg' => round($weekly_revenue_avg),
            'weekly_activity_avg' => round($weekly_activity_avg),
            'weekly_cs_avg' => round($weekly_cs_avg, 1),
            'weekly_growth_rate' => $weekly_growth_rate,
            'next_day_projection' => $next_day_projection,
            'trend_direction' => $weekly_growth_rate > 5 ? 'NAIK' : ($weekly_growth_rate < -5 ? 'TURUN' : 'STABIL'),
            'weekly_consistency' => $weekly_data->count() >= 7 ? 'LENGKAP' : 'PARTIAL',
            'best_day_this_week' => $weekly_data->sortByDesc('daily_total')->first(),
            'worst_day_this_week' => $weekly_data->sortBy('daily_total')->first()
        ];
    }
}
