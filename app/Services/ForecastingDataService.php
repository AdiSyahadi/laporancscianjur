<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ForecastingDataService
{
    /**
     * Gather comprehensive data untuk forecasting analysis
     */
    public function gatherForecastingData($useWorkWeek = true)
    {
        if ($useWorkWeek) {
            // Gunakan minggu kerja (Senin-Sabtu)
            $today = Carbon::today();
            $startOfWeek = $today->copy()->startOfWeek(Carbon::MONDAY);
            $endOfWeek = $today->copy()->startOfWeek(Carbon::MONDAY)->addDays(5); // Sabtu
            
            // Jika hari ini masih dalam minggu kerja, gunakan sampai hari ini
            // Jika sudah Minggu, gunakan minggu kerja lengkap sebelumnya
            if ($today->dayOfWeek == Carbon::SUNDAY) {
                $startOfWeek = $startOfWeek->subWeek();
                $endOfWeek = $endOfWeek->subWeek();
            } else {
                $endOfWeek = min($today, $endOfWeek);
            }
            
            $days = $startOfWeek->diffInDays($endOfWeek) + 1;
        } else {
            // Gunakan 7 hari mundur dari hari ini (sistem lama)
            $today = Carbon::today();
            $startOfWeek = $today->copy()->subDays(6);
            $endOfWeek = $today;
            $days = 7;
        }
        
        // 1. HISTORICAL DAILY TRENDS
        $dailyTrends = $this->getDailyTrendsForPeriod($startOfWeek, $endOfWeek);
        
        // 2. CS PERFORMANCE PATTERNS
        $csPatterns = $this->getCSPerformancePatterns($startOfWeek, $endOfWeek);
        
        // 3. TEAM EFFICIENCY ANALYSIS
        $teamAnalysis = $this->getTeamEfficiencyAnalysis($startOfWeek, $endOfWeek);
        
        // 4. TIME PATTERN ANALYSIS
        $timePatterns = $this->getTimePatterns($startOfWeek, $endOfWeek);
        
        // 5. PROGRAM EFFECTIVENESS
        $programAnalysis = $this->getProgramEffectiveness($startOfWeek, $endOfWeek);
        
        return [
            'period_analysis' => [
                'start_date' => $startOfWeek->format('Y-m-d'),
                'end_date' => $endOfWeek->format('Y-m-d'),
                'total_days' => $days,
                'period_type' => $useWorkWeek ? 'work_week' : 'rolling_7_days'
            ],
            'daily_trends' => $dailyTrends,
            'cs_patterns' => $csPatterns,
            'team_analysis' => $teamAnalysis,
            'time_patterns' => $timePatterns,
            'program_analysis' => $programAnalysis,
            'summary_metrics' => $this->calculateSummaryMetrics($dailyTrends, $csPatterns, $teamAnalysis)
        ];
    }
    
    /**
     * Daily revenue and activity trends untuk periode tertentu
     */
    private function getDailyTrendsForPeriod($startDate, $endDate)
    {
        $trends = collect();
        $currentDate = $startDate->copy();
        
        while ($currentDate->lte($endDate)) {
            $dayData = DB::table('laporans')
                ->select(
                    DB::raw('SUM(jml_perolehan) as daily_revenue'),
                    DB::raw('COUNT(*) as total_activities'),
                    DB::raw('COUNT(DISTINCT nama_cs) as active_cs'),
                    DB::raw('COUNT(DISTINCT no_hp) as unique_donors'),
                    DB::raw('AVG(jml_perolehan) as avg_per_activity')
                )
                ->whereDate('tanggal', $currentDate)
                ->first();
                
            $trends->push([
                'date' => $currentDate->format('Y-m-d'),
                'day_name' => $currentDate->format('l'),
                'day_name_id' => $this->getDayNameIndonesian($currentDate->dayOfWeek),
                'revenue' => (float) $dayData->daily_revenue ?: 0,
                'activities' => (int) $dayData->total_activities ?: 0,
                'active_cs' => (int) $dayData->active_cs ?: 0,
                'unique_donors' => (int) $dayData->unique_donors ?: 0,
                'avg_per_activity' => (float) $dayData->avg_per_activity ?: 0
            ]);
            
            $currentDate->addDay();
        }
        
        return $trends;
    }

    /**
     * Get nama hari dalam bahasa Indonesia
     */
    private function getDayNameIndonesian($dayOfWeek)
    {
        $days = [
            0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 
            3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'
        ];
        return $days[$dayOfWeek];
    }

    /**
     * Daily revenue and activity trends (method lama untuk backward compatibility)
     */
    private function getDailyTrends($today, $days)
    {
        $startDate = $today->copy()->subDays($days-1);
        $endDate = $today;
        return $this->getDailyTrendsForPeriod($startDate, $endDate);
    }
    
    /**
     * CS performance patterns and predictions
     */
    private function getCSPerformancePatterns($startDate, $endDate)
    {
        return DB::table('laporans')
            ->leftJoin('target_harian_cs', 'laporans.nama_cs', '=', 'target_harian_cs.nama_cs')
            ->select(
                'laporans.nama_cs',
                'laporans.tim',
                DB::raw('COUNT(DISTINCT tanggal) as active_days'),
                DB::raw('SUM(jml_perolehan) as total_revenue'),
                DB::raw('AVG(jml_perolehan) as daily_avg'),
                DB::raw('MAX(jml_perolehan) as best_day'),
                DB::raw('MIN(jml_perolehan) as worst_day'),
                DB::raw('COALESCE(target_harian_cs.target_harian, 0) as target'),
                DB::raw('SUM(jml_perolehan) / COUNT(DISTINCT tanggal) as avg_daily_performance'),
                DB::raw('STDDEV(jml_perolehan) as performance_variance')
            )
            ->whereBetween('laporans.tanggal', [$startDate, $endDate])
            ->groupBy('laporans.nama_cs', 'laporans.tim', 'target_harian_cs.target_harian')
            ->orderByDesc('total_revenue')
            ->get()
            ->map(function($cs) use ($startDate, $endDate) {
                $workDays = $startDate->diffInDaysFiltered(function($date) {
                    return $date->dayOfWeek != Carbon::SUNDAY;
                }, $endDate) + 1;
                
                // Fokus pada performa harian, bukan target mingguan
                $dailyAverage = $cs->active_days > 0 ? $cs->total_revenue / $cs->active_days : 0;
                $consistency = $cs->daily_avg > 0 ? ($cs->daily_avg / max($cs->best_day, 1)) * 100 : 0;
                
                // Hitung pencapaian terhadap target HARIAN (bukan mingguan)
                $daily_target_achievement = $cs->target > 0 ? ($dailyAverage / $cs->target) * 100 : 0;
                
                return [
                    'nama_cs' => $cs->nama_cs,
                    'tim' => $cs->tim,
                    'active_days' => $cs->active_days,
                    'total_revenue' => (float) $cs->total_revenue,
                    'daily_avg' => (float) $dailyAverage,
                    'daily_target' => (float) $cs->target,
                    'consistency_rate' => round($consistency, 1),
                    'daily_target_achievement' => round($daily_target_achievement, 1),
                    'work_days_in_period' => $workDays
                ];
            });
    }
    
    /**
     * Team efficiency and collaboration analysis
     */
    private function getTeamEfficiencyAnalysis($startDate, $endDate)
    {
        return DB::table('laporans')
            ->select(
                'tim',
                DB::raw('COUNT(DISTINCT nama_cs) as team_size'),
                DB::raw('SUM(jml_perolehan) as team_revenue'),
                DB::raw('AVG(jml_perolehan) as avg_per_member'),
                DB::raw('COUNT(*) as total_activities'),
                DB::raw('COUNT(DISTINCT tanggal) as active_days')
            )
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->groupBy('tim')
            ->get()
            ->map(function($team) {
                $efficiency_score = $team->team_size > 0 ? $team->team_revenue / $team->team_size : 0;
                
                return [
                    'tim' => $team->tim,
                    'team_size' => $team->team_size,
                    'total_revenue' => (float) $team->team_revenue,
                    'efficiency_score' => round($efficiency_score, 0),
                    'avg_per_member' => round((float) $team->avg_per_member, 0),
                    'activity_rate' => round($team->total_activities / max($team->active_days, 1), 1)
                ];
            });
    }
    
    /**
     * Time pattern analysis untuk optimal scheduling
     */
    private function getTimePatterns($startDate, $endDate)
    {
        return DB::table('laporans')
            ->select(
                DB::raw('HOUR(STR_TO_DATE(perolehan_jam, "%H:%i:%s")) as hour'),
                DB::raw('COUNT(*) as activity_count'),
                DB::raw('AVG(jml_perolehan) as avg_revenue'),
                DB::raw('SUM(jml_perolehan) as total_revenue')
            )
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('perolehan_jam', '!=', '')
            ->whereNotNull('perolehan_jam')
            ->groupBy(DB::raw('HOUR(STR_TO_DATE(perolehan_jam, "%H:%i:%s"))'))
            ->orderBy('hour')
            ->get()
            ->map(function($hour) {
                return [
                    'hour' => $hour->hour,
                    'activity_count' => $hour->activity_count,
                    'avg_revenue' => round((float) $hour->avg_revenue, 0),
                    'efficiency_score' => round($hour->total_revenue / max($hour->activity_count, 1), 0)
                ];
            });
    }
    
    /**
     * Program/source effectiveness analysis
     */
    private function getProgramEffectiveness($startDate, $endDate)
    { DB::table('laporans')
            ->select(
                'hasil_dari as program',
                DB::raw('COUNT(*) as frequency'),
                DB::raw('AVG(jml_perolehan) as avg_revenue'),
                DB::raw('SUM(jml_perolehan) as total_revenue'),
                DB::raw('COUNT(DISTINCT nama_cs) as cs_involved')
            )
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('hasil_dari', '!=', '')
            ->whereNotNull('hasil_dari')
            ->groupBy('hasil_dari')
            ->orderByDesc('total_revenue')
            ->get()
            ->map(function($program) {
                return [
                    'program' => $program->program,
                    'frequency' => $program->frequency,
                    'avg_revenue' => round((float) $program->avg_revenue, 0),
                    'total_revenue' => (float) $program->total_revenue,
                    'roi_score' => round($program->total_revenue / max($program->frequency, 1), 0)
                ];
            });
    }
    
    /**
     * Calculate growth potential for CS
     */
    private function calculateGrowthPotential($cs)
    {
        $variance_factor = $cs->performance_variance > 0 ? min($cs->performance_variance / $cs->daily_avg, 1) : 0;
        $activity_factor = min($cs->active_days / 7, 1);
        
        return round((1 - $variance_factor) * $activity_factor * 100, 1);
    }
    
    /**
     * Calculate summary metrics untuk context
     */
    private function calculateSummaryMetrics($dailyTrends, $csPatterns, $teamAnalysis)
    {
        $totalRevenue = $dailyTrends->sum('revenue');
        $avgDailyRevenue = $dailyTrends->avg('revenue');
        $lastDayRevenue = $dailyTrends->last()['revenue'] ?? 0;
        $firstDayRevenue = $dailyTrends->first()['revenue'] ?? 1;
        
        // Improved growth calculation - use day before last if today is 0
        $growthRate = 0;
        if ($lastDayRevenue == 0 && $dailyTrends->count() > 1) {
            // If today is 0, compare yesterday with day before
            $yesterday = $dailyTrends->slice(-2, 1)->first()['revenue'] ?? 0;
            $dayBeforeYesterday = $dailyTrends->slice(-3, 1)->first()['revenue'] ?? 1;
            $growthRate = $dayBeforeYesterday > 0 ? (($yesterday - $dayBeforeYesterday) / $dayBeforeYesterday) * 100 : 0;
        } elseif ($firstDayRevenue > 0) {
            $growthRate = (($lastDayRevenue - $firstDayRevenue) / $firstDayRevenue) * 100;
        }
        
        return [
            'total_revenue' => $totalRevenue,
            'avg_daily_revenue' => round($avgDailyRevenue, 0),
            'growth_rate' => round($growthRate, 1),
            'active_cs_count' => $csPatterns->count(),
            'team_count' => $teamAnalysis->count(),
            'best_performing_cs' => $csPatterns->first()['nama_cs'] ?? 'N/A',
            'most_efficient_team' => $teamAnalysis->sortByDesc('efficiency_score')->first()['tim'] ?? 'N/A'
        ];
    }
}