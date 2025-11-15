<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ForecastingDataService
{
    /**
     * Gather comprehensive data untuk MONTHLY forecasting analysis
     * Monthly lebih reliable karena:
     * 1. Weekly volatility terlalu tinggi (CV 131% vs Monthly 40%)
     * 2. Hari Jumat mendistorsi rata-rata (10x hari lain)
     * 3. CS tidak konsisten aktif setiap hari
     * 4. Monthly lebih actionable untuk planning
     */
    public function gatherForecastingData($useMonthly = true)
    {
        if ($useMonthly) {
            // MONTHLY FORECASTING - More stable and actionable
            $today = Carbon::today();
            
            // Current month (dari tanggal 1 sampai hari ini)
            $currentMonthStart = $today->copy()->startOfMonth();
            $currentMonthEnd = $today;
            
            // Last month (bulan lalu lengkap)
            $lastMonthStart = $today->copy()->subMonth()->startOfMonth();
            $lastMonthEnd = $today->copy()->subMonth()->endOfMonth();
            
            // 2 months ago (untuk 3-month trend)
            $twoMonthsStart = $today->copy()->subMonths(2)->startOfMonth();
            $twoMonthsEnd = $today->copy()->subMonths(2)->endOfMonth();
            
            // 3 months ago (untuk 3-month trend)
            $threeMonthsStart = $today->copy()->subMonths(3)->startOfMonth();
            $threeMonthsEnd = $today->copy()->subMonths(3)->endOfMonth();
            
        } else {
            // LEGACY WEEKLY MODE (untuk backward compatibility)
            $today = Carbon::today();
            $startOfWeek = $today->copy()->startOfWeek(Carbon::MONDAY);
            $endOfWeek = $today->copy()->startOfWeek(Carbon::MONDAY)->addDays(5);
            
            if ($today->dayOfWeek == Carbon::SUNDAY) {
                $startOfWeek = $startOfWeek->subWeek();
                $endOfWeek = $endOfWeek->subWeek();
            } else {
                $endOfWeek = min($today, $endOfWeek);
            }
            
            $currentMonthStart = $startOfWeek;
            $currentMonthEnd = $endOfWeek;
            $lastMonthStart = $startOfWeek->copy()->subWeek();
            $lastMonthEnd = $endOfWeek->copy()->subWeek();
            $twoMonthsStart = $lastMonthStart->copy()->subWeek();
            $twoMonthsEnd = $lastMonthEnd->copy()->subWeek();
            $threeMonthsStart = $twoMonthsStart->copy()->subWeek();
            $threeMonthsEnd = $twoMonthsEnd->copy()->subWeek();
        }
        
        if ($useMonthly) {
            // MONTHLY FORECASTING STRUCTURE
            return [
                'period_analysis' => [
                    'type' => 'monthly',
                    'current_month' => $currentMonthStart->format('F Y'),
                    'current_month_start' => $currentMonthStart->format('Y-m-d'),
                    'current_month_end' => $currentMonthEnd->format('Y-m-d'),
                    'days_so_far' => $currentMonthStart->diffInDays($currentMonthEnd) + 1,
                    'total_days_in_month' => $currentMonthStart->daysInMonth,
                ],
                'current_month' => $this->getMonthlyPerformance($currentMonthStart, $currentMonthEnd),
                'last_month' => $this->getMonthlyPerformance($lastMonthStart, $lastMonthEnd),
                'two_months_ago' => $this->getMonthlyPerformance($twoMonthsStart, $twoMonthsEnd),
                'three_months_ago' => $this->getMonthlyPerformance($threeMonthsStart, $threeMonthsEnd),
                'cs_activity_analysis' => $this->getCSActivityAnalysis($currentMonthStart, $currentMonthEnd),
                'trend_analysis' => $this->getMonthlyTrendAnalysis($currentMonthStart, $lastMonthStart, $twoMonthsStart, $threeMonthsStart),
                'coaching_insights' => $this->getCoachingInsights($currentMonthStart, $currentMonthEnd),
            ];
        } else {
            // LEGACY WEEKLY STRUCTURE
            $dailyTrends = $this->getDailyTrendsForPeriod($currentMonthStart, $currentMonthEnd);
            $csPatterns = $this->getCSPerformancePatterns($currentMonthStart, $currentMonthEnd);
            $teamAnalysis = $this->getTeamEfficiencyAnalysis($currentMonthStart, $currentMonthEnd);
            $timePatterns = $this->getTimePatterns($currentMonthStart, $currentMonthEnd);
            $programAnalysis = $this->getProgramEffectiveness($currentMonthStart, $currentMonthEnd);
            
            return [
                'period_analysis' => [
                    'start_date' => $currentMonthStart->format('Y-m-d'),
                    'end_date' => $currentMonthEnd->format('Y-m-d'),
                    'total_days' => $currentMonthStart->diffInDays($currentMonthEnd) + 1,
                    'period_type' => 'weekly_legacy'
                ],
                'daily_trends' => $dailyTrends,
                'cs_patterns' => $csPatterns,
                'team_analysis' => $teamAnalysis,
                'time_patterns' => $timePatterns,
                'program_analysis' => $programAnalysis,
                'summary_metrics' => $this->calculateSummaryMetrics($dailyTrends, $csPatterns, $teamAnalysis)
            ];
        }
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
                
                // Consistency: pakai Coefficient of Variation (CV)
                // CV = (std_dev / mean) × 100
                // Lower CV = more consistent, Higher CV = more volatile
                // Invert to percentage: 100 - CV untuk interpretasi "higher = more consistent"
                $cv = $dailyAverage > 0 ? ($cs->performance_variance / $dailyAverage) * 100 : 0;
                $consistency = max(0, min(100, 100 - $cv)); // Clamp between 0-100
                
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
                DB::raw('COUNT(*) as total_activities'),
                DB::raw('COUNT(DISTINCT tanggal) as active_days')
            )
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->groupBy('tim')
            ->get()
            ->map(function($team) {
                // Efficiency score = revenue per CS member (total revenue / team size)
                $efficiency_score = $team->team_size > 0 ? $team->team_revenue / $team->team_size : 0;
                
                // Revenue per activity (average donation per transaction)
                $revenue_per_activity = $team->total_activities > 0 ? $team->team_revenue / $team->total_activities : 0;
                
                return [
                    'tim' => $team->tim,
                    'team_size' => $team->team_size,
                    'total_revenue' => (float) $team->team_revenue,
                    'efficiency_score' => round($efficiency_score, 0),
                    'revenue_per_activity' => round($revenue_per_activity, 0),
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
    {
        return DB::table('laporans')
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
        
        // IMPROVED: Linear regression untuk growth rate yang akurat
        // Menggunakan least squares method untuk hitung trend slope
        $growthRate = $this->calculateLinearGrowthRate($dailyTrends);
        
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
    
    /**
     * Calculate growth rate menggunakan linear regression
     * Lebih akurat dari simple first vs last comparison
     */
    private function calculateLinearGrowthRate($dailyTrends)
    {
        $n = $dailyTrends->count();
        
        // Minimum 2 hari untuk hitung growth
        if ($n < 2) {
            return 0;
        }
        
        // Jika semua data 0, return 0
        if ($dailyTrends->sum('revenue') == 0) {
            return 0;
        }
        
        // Linear regression: y = mx + b
        // m (slope) = trend growth per hari
        $sumX = 0;      // sum of x (day index: 0, 1, 2, 3, 4...)
        $sumY = 0;      // sum of y (revenue)
        $sumXY = 0;     // sum of x*y
        $sumX2 = 0;     // sum of x^2
        
        foreach($dailyTrends as $index => $day) {
            $x = $index;
            $y = $day['revenue'];
            
            $sumX += $x;
            $sumY += $y;
            $sumXY += $x * $y;
            $sumX2 += $x * $x;
        }
        
        // Calculate slope (m)
        $denominator = ($n * $sumX2) - ($sumX * $sumX);
        
        if ($denominator == 0) {
            // Fallback: compare average of first half vs second half
            return $this->calculateAverageGrowthRate($dailyTrends);
        }
        
        $slope = (($n * $sumXY) - ($sumX * $sumY)) / $denominator;
        
        // Calculate intercept (b) untuk baseline
        $intercept = ($sumY - ($slope * $sumX)) / $n;
        
        // Growth rate = (slope / baseline) * 100
        // Baseline = revenue di titik tengah periode
        $midPoint = ($n - 1) / 2;
        $baseline = $slope * $midPoint + $intercept;
        
        if ($baseline <= 0) {
            // Fallback jika baseline negatif atau 0
            return $this->calculateAverageGrowthRate($dailyTrends);
        }
        
        // Growth rate per hari as percentage of baseline
        $dailyGrowthRate = ($slope / $baseline) * 100;
        
        // Total growth rate untuk seluruh periode
        $totalGrowthRate = $dailyGrowthRate * ($n - 1);
        
        return $totalGrowthRate;
    }
    
    /**
     * Fallback: Average-based growth rate
     * Bandingkan rata-rata setengah pertama vs setengah kedua
     */
    private function calculateAverageGrowthRate($dailyTrends)
    {
        $n = $dailyTrends->count();
        
        if ($n < 2) {
            return 0;
        }
        
        $midPoint = (int)($n / 2);
        
        // Average dari setengah pertama
        $firstHalf = $dailyTrends->take($midPoint);
        $firstAvg = $firstHalf->count() > 0 ? $firstHalf->avg('revenue') : 1;
        
        // Average dari setengah kedua
        $secondHalf = $dailyTrends->slice($midPoint);
        $secondAvg = $secondHalf->count() > 0 ? $secondHalf->avg('revenue') : 0;
        
        if ($firstAvg <= 0) {
            return 0;
        }
        
        return (($secondAvg - $firstAvg) / $firstAvg) * 100;
    }
    
    /**
     * ============================================
     * MONTHLY FORECASTING METHODS
     * ============================================
     */
    
    /**
     * Get monthly performance data
     */
    private function getMonthlyPerformance($startDate, $endDate)
    {
        $monthData = DB::table('laporans')
            ->select(
                DB::raw('SUM(jml_perolehan) as total_revenue'),
                DB::raw('COUNT(DISTINCT tanggal) as active_days'),
                DB::raw('COUNT(DISTINCT nama_cs) as active_cs'),
                DB::raw('COUNT(*) as total_activities'),
                DB::raw('COUNT(DISTINCT no_hp) as unique_donors'),
                DB::raw('AVG(jml_perolehan) as avg_per_activity')
            )
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->first();
        
        $totalRevenue = (float) ($monthData->total_revenue ?? 0);
        $activeDays = (int) ($monthData->active_days ?? 1);
        $avgDailyRevenue = $totalRevenue / max($activeDays, 1);
        
        return [
            'month' => $startDate->format('F Y'),
            'total_revenue' => $totalRevenue,
            'active_days' => $activeDays,
            'active_cs' => (int) ($monthData->active_cs ?? 0),
            'total_activities' => (int) ($monthData->total_activities ?? 0),
            'unique_donors' => (int) ($monthData->unique_donors ?? 0),
            'avg_daily_revenue' => $avgDailyRevenue,
            'avg_per_activity' => (float) ($monthData->avg_per_activity ?? 0),
        ];
    }
    
    /**
     * CS Activity Analysis - Aktif, Partial, Tidak Aktif
     */
    private function getCSActivityAnalysis($startDate, $endDate)
    {
        $totalDays = $startDate->diffInDays($endDate) + 1;
        $threshold_active = (int)($totalDays * 0.7); // ≥70% hari = aktif
        $threshold_partial = 1; // ≥1 hari tapi <70% = partial
        
        // Get all registered CS
        $allCS = DB::table('target_harian_cs')
            ->select('nama_cs', 'tim')
            ->get()
            ->keyBy('nama_cs');
        
        // Get CS activity in this period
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
            ->get()
            ->keyBy('nama_cs');
        
        $csData = [
            'active' => [],
            'partial' => [],
            'inactive' => []
        ];
        
        foreach($allCS as $csName => $csInfo) {
            if(isset($csActivity[$csName])) {
                $activity = $csActivity[$csName];
                $days = $activity->active_days;
                
                // FIX: Gunakan total_revenue / active_days, bukan AVG(jml_perolehan)
                // avg_per_day dari DB = rata-rata per LAPORAN (salah jika multiple laporan/hari)
                // avg_daily yang benar = total / hari
                $avgDaily = $activity->total_revenue / max($days, 1);
                
                $csRecord = [
                    'nama_cs' => $csName,
                    'tim' => $activity->tim,
                    'active_days' => $days,
                    'total_revenue' => (float) $activity->total_revenue,
                    'avg_daily' => (float) $avgDaily,
                    'last_active' => $activity->last_active,
                    'activity_rate' => round(($days / $totalDays) * 100, 1)
                ];
                
                if($days >= $threshold_active) {
                    $csData['active'][] = $csRecord;
                } else {
                    $csData['partial'][] = $csRecord;
                }
            } else {
                $csData['inactive'][] = [
                    'nama_cs' => $csName,
                    'tim' => $csInfo->tim,
                    'active_days' => 0,
                    'total_revenue' => 0,
                    'avg_daily' => 0,
                    'last_active' => null,
                    'activity_rate' => 0
                ];
            }
        }
        
        // Sort by revenue
        usort($csData['active'], fn($a, $b) => $b['total_revenue'] <=> $a['total_revenue']);
        usort($csData['partial'], fn($a, $b) => $b['total_revenue'] <=> $a['total_revenue']);
        
        return [
            'total_cs' => $allCS->count(),
            'active_count' => count($csData['active']),
            'partial_count' => count($csData['partial']),
            'inactive_count' => count($csData['inactive']),
            'active_rate' => round((count($csData['active']) / max($allCS->count(), 1)) * 100, 1),
            'active_cs' => $csData['active'],
            'partial_cs' => $csData['partial'],
            'inactive_cs' => $csData['inactive'],
        ];
    }
    
    /**
     * Monthly trend analysis - MoM growth
     */
    private function getMonthlyTrendAnalysis($currentStart, $lastStart, $twoMonthsStart, $threeMonthsStart)
    {
        $current = $this->getMonthlyPerformance($currentStart, Carbon::now());
        $last = $this->getMonthlyPerformance($lastStart, $lastStart->copy()->endOfMonth());
        $twoMonths = $this->getMonthlyPerformance($twoMonthsStart, $twoMonthsStart->copy()->endOfMonth());
        $threeMonths = $this->getMonthlyPerformance($threeMonthsStart, $threeMonthsStart->copy()->endOfMonth());
        
        // Month-over-Month growth
        $momGrowth = $last['avg_daily_revenue'] > 0 
            ? (($current['avg_daily_revenue'] - $last['avg_daily_revenue']) / $last['avg_daily_revenue']) * 100
            : 0;
        
        // 3-month trend (linear regression on monthly averages)
        $months = [
            $threeMonths['avg_daily_revenue'],
            $twoMonths['avg_daily_revenue'],
            $last['avg_daily_revenue']
        ];
        
        $n = 3;
        $sumX = 0 + 1 + 2; // months 0, 1, 2
        $sumY = array_sum($months);
        $sumXY = (0 * $months[0]) + (1 * $months[1]) + (2 * $months[2]);
        $sumX2 = 0 + 1 + 4; // 0^2 + 1^2 + 2^2
        
        $denominator = ($n * $sumX2) - ($sumX * $sumX);
        $slope = $denominator != 0 ? (($n * $sumXY) - ($sumX * $sumY)) / $denominator : 0;
        
        $trend = $slope > 1000000 ? 'strong_growth' : 
                ($slope > 0 ? 'moderate_growth' : 
                ($slope < -1000000 ? 'declining' : 'stable'));
        
        // Projection for next month
        $projection = $current['avg_daily_revenue'] + $slope;
        
        // Required increase calculation - LEBIH REALISTIS
        if ($slope > 100000) {
            // Strong growth: gunakan slope penuh
            $requiredIncrease = $slope;
            $targetType = 'growth_continuation';
        } elseif ($slope > 0) {
            // Moderate growth: gunakan slope + sedikit boost
            $requiredIncrease = $slope;
            $targetType = 'moderate_growth';
        } elseif ($slope < -500000) {
            // Declining: target recovery ke rata-rata 3 bulan
            $avgLast3Months = array_sum($months) / 3;
            $requiredIncrease = max(0, $avgLast3Months - $current['avg_daily_revenue']);
            $targetType = 'recovery';
            $projection = $avgLast3Months; // Recovery ke baseline
        } else {
            // Stable/slight decline: target moderat +10%
            $requiredIncrease = $current['avg_daily_revenue'] * 0.10;
            $targetType = 'moderate_improvement';
            $projection = $current['avg_daily_revenue'] + $requiredIncrease;
        }
        
        return [
            'mom_growth' => round($momGrowth, 1),
            'trend_direction' => $trend,
            'slope' => $slope,
            'projected_daily_avg_next_month' => max(0, $projection),
            'required_increase' => round($requiredIncrease, 0),
            'target_type' => $targetType,
        ];
    }
    
    /**
     * Coaching insights - Sopan, actionable, specific
     */
    private function getCoachingInsights($startDate, $endDate)
    {
        $csActivity = $this->getCSActivityAnalysis($startDate, $endDate);
        
        $insights = [];
        
        // Insight untuk CS partial
        if($csActivity['partial_count'] > 0) {
            $partialNames = array_slice(array_column($csActivity['partial_cs'], 'nama_cs'), 0, 3);
            $insights['partial_cs'] = [
                'count' => $csActivity['partial_count'],
                'names' => $partialNames,
                'message' => 'Ada beberapa ustadz/ustadzah yang aktivitasnya masih belum konsisten. InsyaAllah dengan pendampingan yang lebih intensif, kita bisa membantu mereka mencapai potensi maksimal.',
                'action' => 'Jadwalkan coaching session individu untuk memahami kendala dan memberikan support.'
            ];
        }
        
        // Insight untuk CS inactive
        if($csActivity['inactive_count'] > 0) {
            $inactiveNames = array_slice(array_column($csActivity['inactive_cs'], 'nama_cs'), 0, 3);
            $insights['inactive_cs'] = [
                'count' => $csActivity['inactive_count'],
                'names' => $inactiveNames,
                'message' => 'Beberapa CS belum ada aktivitas bulan ini. Barakallahu, mungkin ada kendala yang perlu kita bantu selesaikan bersama.',
                'action' => 'Hubungi untuk mengetahui kondisi dan tawarkan bantuan atau pelatihan ulang jika diperlukan.'
            ];
        }
        
        // Insight untuk top performers
        if(count($csActivity['active_cs']) > 0) {
            $top3 = array_slice($csActivity['active_cs'], 0, 3);
            $insights['top_performers'] = [
                'count' => min(3, count($top3)),
                'data' => $top3,
                'message' => 'Masya Allah, beberapa CS menunjukkan dedikasi yang luar biasa. Semoga Allah membalas setiap usaha mereka.',
                'action' => 'Apresiasi dan pertimbangkan mereka sebagai mentor untuk rekan-rekan yang lain.'
            ];
        }
        
        return $insights;
    }
}