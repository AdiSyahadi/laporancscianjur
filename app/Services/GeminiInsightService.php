<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class GeminiInsightService
{
    private $apiKey;
    private $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
        
        // Debug API key
        if (empty($this->apiKey)) {
            \Log::error('GEMINI_API_KEY is not set in .env file');
        } else {
            \Log::info('Gemini API Key loaded: ' . substr($this->apiKey, 0, 10) . '...');
        }
    }

    public function generateInsight($data)
    {
        // Untuk sementara gunakan enhanced fallback dulu while debugging API
        // Uncomment line di bawah untuk test API call
        // $cacheKey = 'gemini_insight_' . md5(json_encode($data));
        // return Cache::remember($cacheKey, 30 * 60, function () use ($data) {
        //     return $this->callGeminiAPI($data);
        // });
        
        // Gunakan analytics fallback yang sudah diperbaiki untuk CRM
        return $this->getRealDataFallbackInsight($data);
    }

    /**
     * Generate forecasting insights dari comprehensive data analysis
     */
    public function generateForecastingInsight($forecastingData)
    {
        // Force bypass cache untuk debug - pastikan selalu call API
        \Log::info('FORCE CALLING GEMINI API - NO CACHE!');
        return $this->callGeminiAPIForForecasting($forecastingData);
    }

    private function callGeminiAPI($data)
    {
        try {
            $prompt = $this->buildPrompt($data);
            
            // Debug log untuk troubleshooting
            \Log::info('Calling Gemini API with data:', $data);
            
            $response = Http::timeout(15)->post($this->baseUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.8,
                    'topK' => 40,
                    'topP' => 0.95,
                    'maxOutputTokens' => 500, // Increase untuk insight yang lebih detailed
                ],
                'safetySettings' => [
                    [
                        'category' => 'HARM_CATEGORY_HARASSMENT',
                        'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                    ]
                ]
            ]);

            // Debug response
            \Log::info('Gemini API Response Status:', ['status' => $response->status()]);
            \Log::info('Gemini API Response Body:', ['body' => $response->body()]);

            if ($response->successful()) {
                $result = $response->json();
                
                if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                    $insight = $this->formatInsight($result['candidates'][0]['content']['parts'][0]['text']);
                    \Log::info('Generated AI Insight:', ['insight' => $insight]);
                    return $insight;
                }
            }
            
            // Log error untuk debugging
            \Log::warning('Gemini API failed, using fallback', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);
            
            return $this->getRealDataFallbackInsight($data);
            
        } catch (\Exception $e) {
            \Log::error('Gemini API Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return $this->getRealDataFallbackInsight($data);
        }
    }

    private function buildPrompt($data)
    {
        $prompt = "Anda adalah Operations Manager LAZ AL-BAHJAH menganalisis performa operasional harian melalui sistem CRM internal. Berikan analisis profesional dalam Bahasa Indonesia:

=== STATUS OPERASIONAL ===
- Total Perolehan: Rp " . number_format($data['total_donasi']) . "
- Aktivitas: " . $data['jumlah_aktivitas'] . " entries
- CS Operasional: " . $data['cs_aktif'] . " orang
- Pencapaian Target: " . $data['target_progress'] . "%

=== ANALISIS TIM ===
- Tim Utama: " . $data['dominant_tim'] . " (" . $data['dominant_tim_percentage'] . "% dari total perolehan)
- Perolehan Tim Utama: Rp " . number_format($data['dominant_tim_revenue']) . "
- Risk Concentration: " . $data['revenue_concentration_risk'] . "
- Efisiensi Tim: Rp " . number_format($data['team_efficiency']) . " per CS

=== STATUS CS ===
- CS Produktif: " . $data['productive_cs'] . "/" . $data['cs_aktif'] . "
- CS Belum Produktif: " . $data['zero_performers'] . " orang
- Top Performer: " . $data['top_performer_name'] . " (Tim " . $data['top_performer_tim'] . ")
- Perolehan Tertinggi: Rp " . number_format($data['top_performer_revenue']) . "
- Performance Gap: " . $data['performance_gap'] . "% di atas rata-rata

=== PROGRAM OPERASIONAL ===
- Program Utama: " . $data['top_program'] . " (" . number_format($data['top_program_revenue']) . ")
- Share Program: " . ($data['total_donasi'] > 0 ? round(($data['top_program_revenue'] / $data['total_donasi']) * 100, 1) : 0) . "%
- Diversifikasi: " . $data['program_diversity'] . " program aktif

=== PROYEKSI & TREND ===
- Trend Harian: " . ($data['revenue_trend_percentage'] >= 0 ? "+" : "") . $data['revenue_trend_percentage'] . "% vs kemarin
- Jam Operasional Tersisa: " . $data['hours_remaining'] . " jam
- Rate per Jam: Rp " . number_format($data['hourly_average']) . "/jam
- Proyeksi Akhir Hari: Rp " . number_format($data['projected_eod_total']) . "
- Probabilitas Target: " . $data['target_achievability'] . "%

TUGAS ANALISIS CRM:
Berikan 1 laporan operasional yang mencakup:

1. STATUS KRITIKAL (CS belum produktif, konsentrasi risiko, gap performa)
2. REKOMENDASI OPERASIONAL (reallokasi resource, supervisi, program focus)  
3. PROYEKSI & PLANNING (target achievement, end-of-day forecast, next actions)

Format: 3-4 kalimat professional untuk internal operations review. Gunakan bahasa manajemen operasional, bukan marketing/sales pitch.

Contoh tone yang diinginkan:
'STATUS: Tim CABANG menguasai 78% perolehan dengan 5 CS belum produktif memerlukan supervisi. OPERASIONAL: Reallokasi database dari tim dominan dan intensifikasi monitoring required. PROYEKSI: Target 85% achievable dengan rata-rata current performance.'";

        return $prompt;
    }

    private function formatInsight($text)
    {
        // Clean up response dan pastikan format yang benar
        $insight = trim($text);
        $insight = preg_replace('/\n+/', ' ', $insight);
        $insight = preg_replace('/\s+/', ' ', $insight);
        
        // Pastikan ada emoji di awal untuk visual appeal
        if (!preg_match('/^[\p{So}\p{Sk}]/u', $insight)) {
            $insight = '� ' . $insight;
        }
        
        return $insight;
    }

    private function getFallbackInsight($data)
    {
        // Fallback insights yang lebih detailed dan actionable
        $insights = [];
        
        if ($data['target_progress'] >= 100) {
            $insights[] = "🎉 Target harian tercapai {$data['target_progress']}%! Tim menunjukkan konsistensi excellent. Fokus maintenance momentum ini dan evaluasi strategi yang berhasil untuk replikasi besok.";
        } elseif ($data['target_progress'] >= 75) {
            $remaining = 100 - $data['target_progress'];
            $insights[] = "⚡ Progress {$data['target_progress']}% sudah sangat baik, tinggal {$remaining}% lagi. Intensifkan follow-up prospect warm dan optimalkan slot waktu peak hours untuk closing gap.";
        } elseif ($data['target_progress'] >= 50) {
            $insights[] = "� Performa 50%+ menunjukkan foundation solid. Evaluasi konversi rate per CS dan fokus coaching untuk CS dengan performance di bawah average agar keseluruhan tim naik.";
        } else {
            $current_hour = date('H');
            $remaining_hours = 17 - $current_hour; // Asumsi kerja sampai jam 5
            if ($remaining_hours > 0) {
                $insights[] = "🔄 Progress {$data['target_progress']}% masih bisa dikejar dengan {$remaining_hours} jam tersisa. Prioritaskan lead berkualitas tinggi dan lakukan blitz calling session untuk boost performance.";
            } else {
                $insights[] = "📋 Progress hari ini {$data['target_progress']}%. Lakukan review mendalam strategi approach, lead quality, dan timing untuk improvement signifikan besok.";
            }
        }
        
        // Tambahkan insight tentang trend jika ada
        if ($data['trend_percentage'] > 20) {
            $insights[] = " Trend +{$data['trend_percentage']}% vs kemarin sangat encouraging - identifikasi faktor pembeda untuk standardisasi approach.";
        } elseif ($data['trend_percentage'] < -20) {
            $insights[] = " Trend {$data['trend_percentage']}% vs kemarin perlu attention - review lead quality, script approach, atau faktor eksternal yang mempengaruhi.";
        }
        
        return implode('', $insights);
    }

    private function getRealDataFallbackInsight($data)
    {
        // CRM Operations Dashboard - Professional Language
        $insights = [];
        $critical_issues = [];
        
        // Handle zero activity case (early hours or no data)
        if ($data['cs_aktif'] == 0 || $data['total_donasi'] == 0) {
            return "Operasional belum dimulai - tidak ada aktivitas CS tercatat. Sistem siap untuk monitoring performa tim ketika aktivitas fundraising dimulai.";
        }
        
        // 1. ZERO PERFORMERS ANALYSIS
        if (isset($data['zero_performers']) && $data['zero_performers'] >= 3) {
            $critical_issues[] = "PERHATIAN: {$data['zero_performers']} CS belum produktif";
        } elseif (isset($data['zero_performers']) && $data['zero_performers'] > 0) {
            $critical_issues[] = "MONITORING: {$data['zero_performers']} CS memerlukan supervisi";
        }
        
        // 2. TEAM CONCENTRATION ANALYSIS  
        if (isset($data['revenue_concentration_risk']) && $data['revenue_concentration_risk'] == 'HIGH') {
            $critical_issues[] = "DISTRIBUSI: {$data['dominant_tim_percentage']}% perolehan terkonsentrasi di Tim {$data['dominant_tim']}";
        }
        
        // 3. OPERATIONAL RECOMMENDATIONS
        if (isset($data['zero_performers']) && $data['zero_performers'] > ($data['cs_aktif'] / 3)) {
            $insights[] = " Rekomendasikan reallokasi resource dari Tim {$data['dominant_tim']} dan supervisi intensif.";
        }
        
        // 4. TARGET & FORECASTING
        if (isset($data['hours_remaining']) && $data['hours_remaining'] > 0) {
            $eod_gap = $data['projected_eod_total'] - $data['total_donasi'];
            if ($data['target_achievability'] < 80) {
                $insights[] = " Proyeksi akhir hari Rp " . number_format($data['projected_eod_total']) . " - gap Rp " . number_format($eod_gap) . " dalam {$data['hours_remaining']} jam operasional tersisa.";
            } else {
                $insights[] = " Target achievement rate {$data['target_achievability']}% - operasional pada track yang baik.";
            }
        }
        
        // 5. PERFORMANCE TREND ANALYSIS
        $trend_field = isset($data['revenue_trend_percentage']) ? $data['revenue_trend_percentage'] : 
                      (isset($data['trend_percentage']) ? $data['trend_percentage'] : 0);
                      
        if ($trend_field > 50) {
            $insights[] = " Performa harian +{$trend_field}% menunjukkan peningkatan signifikan - dokumentasi best practices untuk standardisasi operasional.";
        } elseif ($trend_field < -20) {
            $insights[] = " Penurunan performa {$trend_field}% - evaluasi strategi dan sumber database diperlukan.";
        }
        
        // COMPILE MANAGEMENT INSIGHT
        $final_insight = implode(' ', array_merge($critical_issues, $insights));
        
        return $final_insight ?: "Status operasional: {$data['cs_aktif']} CS aktif dengan distribusi performa memerlukan review. Fokus pada optimasi resource allocation dan supervisi tim.";
    }

    private function getEnhancedFallbackInsight($data)
    {
        // Enhanced fallback berdasarkan comprehensive analytics
        $insights = [];
        
        // Core performance analysis
        if ($data['target_progress'] >= 100) {
            $insights[] = "🎯 Target tercapai {$data['target_progress']}%! Channel {$data['best_channel']} terbukti efektif dengan conversion rate {$data['conversion_rate']}%.";
        } elseif ($data['target_progress'] >= 75) {
            $insights[] = "⚡ Progress solid {$data['target_progress']}%. Peak hour di {$data['peak_hour']}:00 menunjukkan momentum - maksimalkan window ini untuk closing gap target.";
        } elseif ($data['target_progress'] >= 50) {
            $insights[] = "📈 Foundation baik {$data['target_progress']}%. Follow-up rate {$data['followup_rate']}% perlu ditingkatkan untuk optimasi conversion {$data['conversion_rate']}%.";
        } else {
            $insights[] = "🔄 Progress {$data['target_progress']}% memerlukan strategi intensif. Fokus channel terbaik {$data['best_channel']} dan perbaiki follow-up rate dari {$data['followup_rate']}%.";
        }
        
        // Advanced recommendations berdasarkan data patterns
        if ($data['cs_above_target'] < ($data['cs_aktif'] / 2)) {
            $insights[] = " Hanya {$data['cs_above_target']}/{$data['cs_aktif']} CS mencapai target - perlukan coaching intensif untuk performa tim.";
        }
        
        return trim(implode('', $insights));
    }

    /**
     * Generate narrative forecasting insights berdasarkan comprehensive data
     */
    private function getForecastingFallbackInsight($data)
    {
        $summary = $data['summary_metrics'];
        $dailyTrends = $data['daily_trends'];
        $csPatterns = $data['cs_patterns'];
        $teamAnalysis = $data['team_analysis'];
        
        $narratives = [];
        
        // 1. FUTURE PREDICTION - Next 3-7 Days
        $avgRevenue = $summary['avg_daily_revenue'];
        $trendDirection = $summary['growth_rate'];
        
        // Predict next 3 days based on patterns
        if ($trendDirection > 10) {
            $predictedGrowth = min($trendDirection * 0.7, 25); // Conservative prediction
            $projectedRevenue = $avgRevenue * (1 + ($predictedGrowth / 100));
            $narratives[] = "📈 **Trend Forecast**: Berdasarkan momentum positif " . round($trendDirection, 1) . "%, diprediksi perolehan akan **meningkat " . round($predictedGrowth, 0) . "% dalam 3 hari ke depan** (target: Rp " . number_format($projectedRevenue, 0, ',', '.') . "/hari). Pertahankan strategi current untuk maksimalkan momentum.";
        } elseif ($trendDirection < -10) {
            $recoveryPotential = abs($trendDirection) * 0.5;
            $recoveryRevenue = $avgRevenue * (1 + ($recoveryPotential / 100));
            $narratives[] = "� **Recovery Forecast**: Trend turun " . round(abs($trendDirection), 1) . "% dapat direcover **15-25% dalam 5 hari ke depan** dengan intervensi strategis. Target recovery: Rp " . number_format($recoveryRevenue, 0, ',', '.') . "/hari. Fokus coaching CS dan optimasi database.";
        } else {
            $stableGrowth = 12; // Default growth target
            $stableRevenue = $avgRevenue * (1 + ($stableGrowth / 100));
            $narratives[] = "⚡ **Growth Forecast**: Performa stabil berpotensi **naik 12-18% minggu depan** dengan optimasi tim. Proyeksi target: Rp " . number_format($stableRevenue, 0, ',', '.') . "/hari. Implementasi best practices dari top performer.";
        }
        
        // 2. CS PERFORMANCE PREDICTION - Who will be top next week
        $topPerformer = $csPatterns->first();
        $consistentPerformers = $csPatterns->where('consistency_rate', '>', 70)->take(3);
        
        if ($topPerformer && $topPerformer['target_achievement'] > 90) {
            $narratives[] = " **{$topPerformer['nama_cs']}** diprediksi **maintain posisi #1** dengan potensi 110-120% target. ";
            
            if ($consistentPerformers->count() > 1) {
                $rising = $consistentPerformers->skip(1)->first();
                $narratives[] = "**{$rising['nama_cs']}** berpotensi **naik ke top 3** dengan konsistensi current.";
            }
        }
        
        // 3. TEAM EFFICIENCY PREDICTION
        $bestTeam = $teamAnalysis->sortByDesc('efficiency_score')->first();
        if ($bestTeam) {
            $teamGrowthPotential = round(($bestTeam['efficiency_score'] / $summary['avg_daily_revenue']) * 15, 0);
            $narratives[] = " **Tim {$bestTeam['tim']}** diprediksi **lead performance 20-30%** dalam 2 minggu dengan efisiensi Rp " . number_format($bestTeam['efficiency_score'], 0, ',', '.') . "/anggota.";
        }
        
        // 4. ACTIONABLE RECOMMENDATIONS - What to do next
        $timePatterns = $data['time_patterns'];
        $peakHour = $timePatterns->sortByDesc('efficiency_score')->first();
        
        if ($peakHour && $peakHour['hour'] > 0) {
            $narratives[] = " **Rekomendasi strategis**: Fokus aktivitas di **jam {$peakHour['hour']}:00-" . ($peakHour['hour'] + 2) . ":00** untuk boost 25-35% conversion rate dalam 3 hari ke depan.";
        }
        
        // 5. WEEKLY TARGET PREDICTION
        $weeklyPotential = $avgRevenue * 7 * 1.18; // 18% growth potential
        $narratives[] = " **Target minggu depan**: Rp " . number_format($weeklyPotential, 0, ',', '.') . " dengan confidence level " . $this->calculateConfidenceLevel($dailyTrends) . "%.";
        
        return implode('', $narratives);
    }
    
    /**
     * Calculate confidence level berdasarkan variance dalam trends
     */
    private function calculateConfidenceLevel($dailyTrends)
    {
        if ($dailyTrends->count() < 3) return 70;
        
        $revenues = $dailyTrends->pluck('revenue')->toArray();
        $mean = array_sum($revenues) / count($revenues);
        $variance = array_sum(array_map(function($x) use ($mean) { return pow($x - $mean, 2); }, $revenues)) / count($revenues);
        $stdDev = sqrt($variance);
        
        // Confidence inversely proportional to coefficient of variation
        $coefficientOfVariation = $mean > 0 ? ($stdDev / $mean) : 1;
        $confidence = max(60, min(95, 100 - ($coefficientOfVariation * 100)));
        
        return round($confidence, 0);
    }

    /**
     * Clean predictive forecasting dengan format yang rapi dan variatif
     */
    private function getCleanForecastingInsight($data)
    {
        $summary = $data['summary_metrics'];
        $dailyTrends = $data['daily_trends'];
        $csPatterns = $data['cs_patterns'];
        $teamAnalysis = $data['team_analysis'];
        $timePatterns = $data['time_patterns'];
        $programAnalysis = $data['program_analysis'];
        
        $narratives = [];
        
        // 1. DYNAMIC OPENING BERDASARKAN KONDISI
        $avgRevenue = $summary['avg_daily_revenue'];
        $trendDirection = $summary['growth_rate'];
        
        if ($avgRevenue > 1000000) {
            
            // VARIASI OPENING BERDASARKAN TREND
            if ($trendDirection > 15) {
                $projectedRevenue = $avgRevenue * 1.18;
                $increase = (($projectedRevenue - $avgRevenue) / $avgRevenue) * 100;
                $narratives[] = "� Momentum luar biasa! Performa minggu ini mencatat kenaikan signifikan. Proyeksi minggu depan sangat optimis bisa tembus Rp " . number_format($projectedRevenue, 0, ',', '.') . "/hari (naik " . round($increase, 0) . "%).";
            } elseif ($trendDirection > 5) {
                $projectedRevenue = $avgRevenue * 1.12;
                $narratives[] = "📈 Tren positif terlihat jelas! Berdasarkan pola 7 hari terakhir, target harian bisa naik menjadi Rp " . number_format($projectedRevenue, 0, ',', '.') . " dengan strategi yang tepat.";
            } elseif ($trendDirection < -10) {
                $recoveryTarget = $avgRevenue * 1.08;
                $narratives[] = "⚡ Time untuk recovery! Ada dip dalam performa, tapi dengan fokus yang tepat bisa balik ke Rp " . number_format($recoveryTarget, 0, ',', '.') . "/hari dalam 5-7 hari ke depan.";
            } else {
                $stableTarget = $avgRevenue * 1.1;
                $narratives[] = "🎯 Konsistensi bagus! Performa stabil memberikan foundation solid. Ada ruang untuk boost ke Rp " . number_format($stableTarget, 0, ',', '.') . "/hari.";
            }
            
            // 2. CS PERFORMANCE - FORMAT RAPI DENGAN BULLET POINTS
            $topPerformers = $csPatterns->take(3);
            $lowPerformers = $csPatterns->where('target_achievement', '<', 80)->count();
            
            if ($topPerformers->count() >= 3) {
                $top1 = $topPerformers->get(0);
                $top2 = $topPerformers->get(1); 
                $top3 = $topPerformers->get(2);
                
                $narratives[] = "\n\n🏆 Top Performers:\n";
                $narratives[] = "1️⃣ " . $top1['nama_cs'] . " - " . round($top1['target_achievement'], 0) . "% achievement\n";
                $narratives[] = "2️⃣ " . $top2['nama_cs'] . " - " . round($top2['target_achievement'], 0) . "% solid performance\n";
                $narratives[] = "3️⃣ " . $top3['nama_cs'] . " - " . round($top3['target_achievement'], 0) . "% konsisten\n";
                $narratives[] = "Strategy sharing recommended untuk " . $lowPerformers . " CS yang perlu support.";
            }
            
            // 3. ACTIONABLE INSIGHTS - FORMAT TERSTRUKTUR
            $bestTeam = $teamAnalysis->sortByDesc('efficiency_score')->first();
            $peakHour = $timePatterns->sortByDesc('efficiency_score')->first();
            $bestProgram = $programAnalysis->first();
            
            $narratives[] = "\n\n💡 Key Insights:\n";
            
            if ($bestTeam) {
                $narratives[] = "• Tim " . $bestTeam['tim'] . " memimpin efisiensi (Rp " . number_format($bestTeam['efficiency_score'], 0, ',', '.') . "/anggota)\n";
            }
            
            if ($peakHour && $peakHour['hour'] > 0) {
                $narratives[] = "• Peak hour: " . $peakHour['hour'] . ":00-" . ($peakHour['hour'] + 2) . ":00 (optimal untuk alokasi CS terbaik)\n";
            }
            
            if ($bestProgram && $bestProgram['roi_score'] > 50000) {
                $narratives[] = "• Program '" . $bestProgram['program'] . "' ROI tertinggi - prioritaskan database ini\n";
            }
            
            // 4. SMART TARGET & RECOMMENDATIONS
            $weeklyTarget = $avgRevenue * 7 * 1.12;
            $dailyGap = ($weeklyTarget - ($avgRevenue * 7)) / 7;
            
            $narratives[] = "\n🎯 Next Week Target: Rp " . number_format($weeklyTarget, 0, ',', '.') . " (butuh boost Rp " . number_format($dailyGap, 0, ',', '.') . "/hari)";
            
        } else {
            // KONDISI DATA BELUM CUKUP
            $narratives[] = "📊 AI sedang learning pattern tim Anda. Dalam 3-5 hari ke depan, forecasting akan memberikan insights yang lebih personal dan actionable untuk optimasi harian.";
        }
        
        return implode('', $narratives);
    }

    /**
     * Professional business forecasting format - clear and specific
     */
    private function getProfessionalForecastingInsight($data)
    {
        $summary = $data['summary_metrics'];
        $csPatterns = $data['cs_patterns'];
        $teamAnalysis = $data['team_analysis'];
        $timePatterns = $data['time_patterns'];
        $programAnalysis = $data['program_analysis'];
        
        if ($summary['avg_daily_revenue'] < 1000000) {
            return "Sistem sedang menganalisis pola historis. Forecasting insights akan tersedia setelah akumulasi data operasional yang cukup.";
        }
        
        // 1. EXECUTIVE SUMMARY - dengan penjelasan yang spesifik
        $avgRevenue = $summary['avg_daily_revenue'];
        $trendDirection = $summary['growth_rate'];
        
        $summary_text = "";
        if ($trendDirection > 15) {
            $projectedRevenue = $avgRevenue * 1.18;
            $summary_text = "Perbandingan 7 hari terakhir: performa hari Rabu (kemarin) naik " . round($trendDirection, 1) . "% dibanding hari Jumat minggu lalu. Prediksi minggu depan bisa mencapai Rp " . number_format($projectedRevenue, 0, ',', '.') . "/hari jika tren ini berlanjut.";
        } elseif ($trendDirection > 5) {
            $projectedRevenue = $avgRevenue * 1.12;
            $summary_text = "Analisis 7 hari: ada kenaikan " . round($trendDirection, 1) . "% dari hari pertama ke hari terakhir periode ini. Target realistis minggu depan: Rp " . number_format($projectedRevenue, 0, ',', '.') . "/hari.";
        } elseif ($trendDirection < -10) {
            $recoveryTarget = $avgRevenue * 1.08;
            $summary_text = "Data 7 hari menunjukkan penurunan " . round(abs($trendDirection), 1) . "% dari awal ke akhir periode. Target recovery: Rp " . number_format($recoveryTarget, 0, ',', '.') . "/hari dengan coaching intensif.";
        } else {
            $stableTarget = $avgRevenue * 1.1;
            $summary_text = "Performa 7 hari relatif stabil (fluktuasi hanya " . round(abs($trendDirection), 1) . "%). Potensi naik ke Rp " . number_format($stableTarget, 0, ',', '.') . "/hari dengan optimasi.";
        }
        
        // 2. TOP PERFORMERS - lebih spesifik tentang achievement
        $performer_text = "";
        $topPerformers = $csPatterns->take(3);
        $lowPerformers = $csPatterns->where('target_achievement', '<', 80)->count();
        
        if ($topPerformers->count() >= 3) {
            $performers = [];
            foreach ($topPerformers as $performer) {
                $performers[] = $performer['nama_cs'] . " (" . round($performer['target_achievement'], 1) . "% dari target bulanan)";
            }
            $performer_text = "\n\nCS dengan pencapaian terbaik minggu ini: " . implode(', ', $performers) . ".";
            
            if ($lowPerformers > 0) {
                $performer_text .= " Ada " . $lowPerformers . " CS yang masih perlu bimbingan untuk mencapai target minimal 80%.";
            }
        }
        
        // 3. DATA OPERASIONAL - ganti istilah yang lebih jelas
        $insight_text = "";
        $insights = [];
        
        $bestTeam = $teamAnalysis->sortByDesc('efficiency_score')->first();
        if ($bestTeam) {
            $insights[] = "Tim " . $bestTeam['tim'] . " paling produktif dengan rata-rata Rp " . number_format($bestTeam['efficiency_score'], 0, ',', '.') . " per CS";
        }
        
        $peakHour = $timePatterns->sortByDesc('efficiency_score')->first();
        if ($peakHour && $peakHour['hour'] > 0) {
            $insights[] = "jam kerja terbaik: " . $peakHour['hour'] . ":00-" . ($peakHour['hour'] + 2) . ":00";
        }
        
        $bestProgram = $programAnalysis->first();
        if ($bestProgram && $bestProgram['frequency'] > 5) {
            $insights[] = "sumber leads terbaik: program '" . $bestProgram['program'] . "'";
        }
        
        if (!empty($insights)) {
            $insight_text = "\n\nData tambahan: " . implode(', ', $insights) . ".";
        }
        
        // 4. TARGET MINGGU DEPAN - lebih jelas dan actionable
        $weeklyTarget = $avgRevenue * 7 * 1.12;
        $dailyGap = ($weeklyTarget - ($avgRevenue * 7)) / 7;
        
        $target_text = "\n\nRencana minggu depan: target total Rp " . number_format($weeklyTarget, 0, ',', '.') . ". Untuk mencapai target ini, perlu tambahan effort sekitar Rp " . number_format($dailyGap, 0, ',', '.') . " per hari.";
        
        return $summary_text . $performer_text . $insight_text . $target_text;
    }

    /**
     * Call Gemini API specifically for forecasting dengan prompt yang proper
     */
    private function callGeminiAPIForForecasting($data)
    {
        \Log::info('=== DEBUGGING DATA YANG DIKIRIM KE GEMINI ===');
        \Log::info('Total CS patterns tersedia: ' . $data['cs_patterns']->count());
        \Log::info('CS patterns yang akan dikirim (top 7):');
        foreach($data['cs_patterns']->take(7) as $index => $cs) {
            \Log::info(($index + 1) . '. ' . $cs['nama_cs'] . ' (' . $cs['tim'] . '): Rp ' . number_format($cs['daily_avg']) . '/hari');
        }
        
        try {
            $prompt = $this->buildForecastingPrompt($data);
            
            \Log::info('Prompt yang dikirim ke Gemini (first 1000 chars):');
            \Log::info(substr($prompt, 0, 1000) . '...');
            
            $response = Http::timeout(20)->post($this->baseUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'topK' => 40,
                    'topP' => 0.95,
                    'maxOutputTokens' => 1024,
                ]
            ]);
            
            \Log::info('Gemini API Response Status: ' . $response->status());
            
            if ($response->successful()) {
                $result = $response->json();
                if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                    $generatedText = $result['candidates'][0]['content']['parts'][0]['text'];
                    \Log::info('PURE GEMINI AI RESPONSE: ' . $generatedText);
                    return $this->cleanupResponse($generatedText);
                }
            }
            
            \Log::warning('Gemini API failed for forecasting', ['response' => $response->body()]);
            return $this->getForecastingFallback($data);
            
        } catch (\Exception $e) {
            \Log::error('Gemini API error for forecasting: ' . $e->getMessage());
            return $this->getForecastingFallback($data);
        }
    }

    /**
     * Build specialized prompt untuk forecasting analysis
     */
    private function buildForecastingPrompt($data)
    {
        $summary = $data['summary_metrics'];
        $csPatterns = $data['cs_patterns']->take(7); // Kirim top 7 CS untuk insight yang lebih komprehensif
        $teamAnalysis = $data['team_analysis']->first();
        $timePatterns = $data['time_patterns']->sortByDesc('efficiency_score')->first();
        $periodInfo = $data['period_analysis'];
        
        // Debug logging untuk cek data yang dikirim
        \Log::info('=== DEBUGGING DATA YANG DIKIRIM KE GEMINI ===');
        \Log::info('Total CS patterns tersedia: ' . $data['cs_patterns']->count());
        \Log::info('CS patterns yang dikirim (top 7):');
        foreach($csPatterns as $index => $cs) {
            \Log::info(($index + 1) . ". " . $cs['nama_cs'] . " (" . $cs['tim'] . "): Total Rp " . number_format($cs['total_revenue']) . ", Rata-rata harian: Rp " . number_format($cs['daily_avg']));
        }
        \Log::info('Period info: ' . json_encode($periodInfo));
        \Log::info('Summary metrics: ' . json_encode($summary));
        
        $prompt = "Anda adalah AI analyst untuk CRM fundraising. Berdasarkan data minggu kerja ini, buatkan forecasting insights yang natural dan actionable.\n\n";
        
        $prompt .= "PERIODE ANALISIS:\n";
        $prompt .= "- Tanggal: " . $periodInfo['start_date'] . " sampai " . $periodInfo['end_date'] . "\n";
        $prompt .= "- Hari kerja sejauh ini: " . $periodInfo['total_days'] . " hari (dari total 6 hari kerja dalam seminggu)\n";
        $prompt .= "- Total CS aktif: " . $summary['active_cs_count'] . " CS (berikut top 7 performers)\n";
        
        $prompt .= "\nPERFORMA " . $periodInfo['total_days'] . " HARI KERJA INI:\n";
        $prompt .= "- Rata-rata harian tim: Rp " . number_format($summary['avg_daily_revenue']) . "\n";
        $prompt .= "- Growth rate: " . $summary['growth_rate'] . "%\n";
        
        $prompt .= "\nTOP 7 CS PERFORMANCE (rata-rata harian dalam " . $periodInfo['total_days'] . " hari kerja):\n";
        foreach($csPatterns as $index => $cs) {
            $dailyPerformance = $cs['total_revenue'] / max($cs['work_days_in_period'], 1);
            $prompt .= ($index + 1) . ". " . $cs['nama_cs'] . " (" . $cs['tim'] . "): Rp " . number_format($dailyPerformance) . "/hari\n";
        }
        
        if($teamAnalysis) {
            $prompt .= "\nTIM TERBAIK: " . $teamAnalysis['tim'] . " (efisiensi: Rp " . number_format($teamAnalysis['efficiency_score']) . "/CS per hari)\n";
        }
        
        if($timePatterns && $timePatterns['hour'] > 0) {
            $prompt .= "JAM PRODUKTIF: " . $timePatterns['hour'] . ":00-" . ($timePatterns['hour'] + 2) . ":00\n";
        }
        
        $prompt .= "\nTUGAS: Buatkan forecasting analysis dalam bahasa Indonesia yang:\n";
        $prompt .= "1. Natural dan conversational (bukan formal report)\n";
        $prompt .= "2. Sebutkan 3-5 CS yang perlu apresiasi dan yang perlu support\n";
        $prompt .= "3. Berikan proyeksi sisa minggu ini dan minggu depan\n";
        $prompt .= "4. Insight praktis untuk improvement keseluruhan tim\n";
        $prompt .= "5. Maksimal 4 paragraf, setiap paragraf 1-2 kalimat\n";
        $prompt .= "6. JANGAN gunakan kata '7 hari', gunakan '" . $periodInfo['total_days'] . " hari kerja ini'\n";
        $prompt .= "7. Fokus pada performa HARIAN, bukan target mingguan\n";
        $prompt .= "8. Jangan pakai emoji atau bullet points\n";
        $prompt .= "\nJawab langsung tanpa pembuka:";
        
        // Log prompt yang dikirim ke Gemini
        \Log::info('=== PROMPT YANG DIKIRIM KE GEMINI ===');
        \Log::info($prompt);
        
        return $prompt;
    }

    /**
     * Cleanup response dari Gemini API
     */
    private function cleanupResponse($text)
    {
        $text = trim($text);
        $text = preg_replace('/^(Berdasarkan data|Analisis menunjukkan|Data menunjukkan)/i', '', $text);
        $text = trim($text);
        
        // Pastikan formatting paragraf yang proper
        $paragraphs = explode("\n", $text);
        $paragraphs = array_filter(array_map('trim', $paragraphs));
        
        return implode("\n\n", $paragraphs);
    }

    /**
     * Fallback jika Gemini API gagal - minimal fallback
     */
    private function getForecastingFallback($data)
    {
        $summary = $data['summary_metrics'];
        return "Forecasting AI sedang tidak tersedia. Rata-rata harian: Rp " . number_format($summary['avg_daily_revenue']) . ". Silakan coba lagi dalam beberapa saat untuk mendapat insights AI yang lebih detail.";
    }
}