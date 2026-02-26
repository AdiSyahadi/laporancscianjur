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
        // FORCE BYPASS CACHE untuk debug Smart Insights - pastikan selalu call API
        \Log::info('=== SMART INSIGHTS: FORCE CALLING GEMINI AI - NO CACHE ===');
        return $this->callGeminiAPI($data);
    }

    /**
     * Generate forecasting insights dari comprehensive data analysis
     */
    public function generateForecastingInsight($forecastingData)
    {
        // Detect mode: monthly or weekly legacy
        $isMonthly = isset($forecastingData['current_month']);
        
        \Log::info('=== FORECASTING INSIGHT GENERATION ===');
        \Log::info('Mode: ' . ($isMonthly ? 'MONTHLY' : 'WEEKLY LEGACY'));
        
        if($isMonthly) {
            return $this->callGeminiAPIForMonthlyForecasting($forecastingData);
        } else {
            return $this->callGeminiAPIForForecasting($forecastingData);
        }
    }

    private function callGeminiAPI($data)
    {
        try {
            // DETECT DATA KOSONG - Return early sebelum kirim ke Gemini
            $total_revenue = $data['total_revenue'] ?? 0;
            $total_cs = $data['total_cs'] ?? 0;
            
            if ($total_revenue == 0 || $total_cs == 0) {
                \Log::info('Smart Insights: Empty data detected, returning default message');
                return "Bismillah, data operasional hari ini belum tersedia atau belum ada aktivitas yang tercatat. Sistem menunggu laporan dari tim CS. Silakan pastikan tim sudah melakukan input laporan hari ini. Barakallahu fiikum.";
            }
            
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
                    \Log::info('SMART INSIGHTS PURE GEMINI AI:', ['insight' => $insight]);
                    return $insight;
                }
            }
            
            // Log error untuk debugging
            \Log::warning('Gemini API failed for Smart Insights', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);
            
            // ADDITIVE: Jika quota habis (429), return fallback langsung tanpa retry
            if ($response->status() == 429) {
                \Log::warning('Smart Insights: Quota exceeded, using fallback');
                return $this->getFallbackInsight($data);
            }
            
            // Return error message instead of fallback template
            return "Smart insights sedang tidak tersedia - sistem AI mengalami gangguan. Silakan coba lagi dalam beberapa menit.";
            
        } catch (\Exception $e) {
            \Log::error('Gemini API Error for Smart Insights: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return "Smart insights tidak dapat dimuat - terjadi error koneksi AI. Sistem sedang dalam perbaikan.";
        }
    }

    private function buildPrompt($data)
    {
        $total_revenue = $data['total_revenue'] ?? 0;
        $total_revenue_formatted = number_format($total_revenue, 0, ',', '.');
        $total_cs = $data['total_cs'] ?? 0;
        $total_donors = $data['total_donors'] ?? 0;
        
        // Data validation sudah dilakukan di callGeminiAPI(), 
        // jadi di sini pasti sudah ada data yang valid
        
        $prompt = "⚠️ CRITICAL RULES - WAJIB DIIKUTI:
1. HARUS sebutkan NOMINAL JELAS dengan PENJELASAN KONTEKS
2. DILARANG pakai kata 'target' atau persentase (%)
3. WAJIB jelaskan bahwa angka adalah PEROLEHAN SELURUH TIM (bukan per CS)
4. Gunakan gaya bahasa AHLI DATA yang JELAS dan TERANG
5. Tetap santun dengan kultur pondok pesantren

Anda adalah AHLI DATA ANALYST untuk LAZ AL-BAHJAH. Berikan analisis operasional dengan:
- JELAS dan DETAIL seperti seorang data scientist
- TERANG maknanya, tidak membingungkan atau menyesatkan
- SANTUN dengan bahasa islami
- MEWAKILI profesionalisme ahli data

=== DATA OPERASIONAL HARI INI ===
- Total Perolehan TIM: Rp {$total_revenue_formatted}
  (Catatan: Ini adalah total seluruh {$total_cs} CS mengumpulkan hari ini)
- Jumlah CS Aktif: {$total_cs} ustadz/ustadzah
- Jumlah Donatur: {$total_donors} donatur yang bersedekah
- Top Performer: " . ($data['top_performer'] ?? 'Belum ada') . "
- CS Above Target: " . ($data['cs_above_target'] ?? 0) . " CS (dari {$total_cs} CS aktif)

INSTRUKSI WAJIB (Gaya Ahli Data + Kultur Pesantren):
1. Kalimat PERTAMA: Jelaskan dengan DETAIL dan JELAS
   - Sebutkan 'total perolehan TIM hari ini' (bukan per CS)
   - Nominal: Rp {$total_revenue_formatted}
   - Konteks: Dikumpulkan oleh {$total_cs} CS dari {$total_donors} donatur
2. Kalimat KEDUA: Apresiasi top performer
   - Sebutkan nama CS dengan bahasa santun
   - Jangan membuat CS lain merasa down
3. Kalimat KETIGA: Motivasi dan proyeksi
   - Semangat gotong royong dan amanah
   - Optimisme dengan tawakkal
4. Gaya bahasa:
   - Formal seperti AHLI DATA tapi tetap hangat
   - Islami: Alhamdulillah, Barakallahu fiik, MasyaAllah, InsyaAllah
   - JELAS, TERANG, tidak abstrak atau ambigu
5. DILARANG:
   - Kata 'target', '%', angka persentase
   - Bahasa yang membingungkan atau menyesatkan
   - Tidak jelaskan konteks angka

CONTOH BENAR (Ahli Data + Kultur Pesantren):
'Alhamdulillah, berdasarkan data operasional hari ini, tim fundraising kita berhasil mengumpulkan total Rp {$total_revenue_formatted} dari {$total_donors} donatur yang telah bersedekah. Angka ini adalah hasil gotong royong {$total_cs} ustadz/ustadzah CS yang berikhtiar dengan penuh amanah. Barakallahu fiik kepada " . ($data['top_performer'] ?? 'seluruh tim') . " atas dedikasi terbaiknya, dan InsyaAllah semangat ini terus kita jaga untuk kebaikan bersama.'

CONTOH SALAH:
- 'hari ini terkumpul Rp X...' ❌ (tidak jelaskan ini total TIM atau per CS)
- 'perolehan belum optimal...' ❌ (tidak sebutkan nominal konkret)
- 'mencapai 101%...' ❌ (pakai persentase)
- 'terkumpul Rp X' tanpa konteks ❌ (menyesatkan, harus jelaskan total berapa CS)

Jawab langsung tanpa pembuka:";
        
        return $prompt;
    }

    private function formatInsight($text)
    {
        // Clean up response dan pastikan format yang benar
        $insight = trim($text);
        $insight = preg_replace('/\n+/', ' ', $insight);
        $insight = preg_replace('/\s+/', ' ', $insight);
        
        // Hapus emoji atau karakter khusus yang tidak bisa di-render
        $insight = preg_replace('/[\x{1F600}-\x{1F64F}]|[\x{1F300}-\x{1F5FF}]|[\x{1F680}-\x{1F6FF}]|[\x{1F1E0}-\x{1F1FF}]|[\x{2600}-\x{26FF}]|[\x{2700}-\x{27BF}]/u', '', $insight);
        
        // Clean up extra spaces setelah hapus emoji
        $insight = preg_replace('/\s+/', ' ', $insight);
        $insight = trim($insight);
        
        return $insight;
    }

    private function getFallbackInsight($data)
    {
        try {
            \Log::info('=== FALLBACK INSIGHT CALLED ===', ['data_keys' => array_keys($data)]);
            
            // Extract data dengan safe access
            $target_progress = $data['target_progress'] ?? 0;
            $trend_percentage = $data['trend'] ?? $data['trend_percentage'] ?? 0;
            $total_revenue = $data['total_revenue'] ?? 0;
            $total_cs = $data['total_cs'] ?? 0;
            $total_donors = $data['total_donors'] ?? 0;
            $top_performer = $data['top_performer'] ?? null;
            $cs_above_target = $data['cs_above_target'] ?? 0;
            
            \Log::info('Fallback extracted data', compact('target_progress', 'trend_percentage', 'total_revenue', 'total_cs'));
            
            // Format data untuk tampilan
            $revenue_formatted = "Rp " . number_format($total_revenue, 0, ',', '.');
            
            // Template insight dengan kultur pondok pesantren
            $insights = [];
            
            // Pembuka dengan bismillah/alhamdulillah
            $insights[] = "Alhamdulillah, hari ini tim fundraising mencatat perolehan {$revenue_formatted} dari {$total_donors} donatur yang telah bersedekah. Saat ini {$total_cs} ustadz/ustadzah CS telah melaporkan aktivitas mereka.";
            
            // Progress target (jika ada) dengan bahasa santun
            if ($target_progress > 0) {
                if ($target_progress >= 100) {
                    $insights[] = " Masya Allah, pencapaian hari ini sangat baik dengan progress {$target_progress}%. Semoga konsistensi ini terus terjaga bi idznillah.";
                } elseif ($target_progress >= 75) {
                    $remaining = 100 - $target_progress;
                    $insights[] = " Progress {$target_progress}% sudah sangat baik, InsyaAllah tinggal {$remaining}% lagi untuk mencapai harapan hari ini.";
                } elseif ($target_progress >= 50) {
                    $insights[] = " Progress {$target_progress}% menunjukkan kinerja yang baik. Mari kita terus semangat untuk optimalisasi perolehan.";
                } else {
                    $current_hour = date('H');
                    $remaining_hours = 17 - $current_hour;
                    if ($remaining_hours > 0) {
                        $insights[] = " Progress {$target_progress}% dengan {$remaining_hours} jam tersisa. Mari tingkatkan ikhtiar dan fokus pada pendekatan yang efektif, InsyaAllah berkah akan mengalir.";
                    } else {
                        $insights[] = " Progress {$target_progress}% hari ini. Mari evaluasi strategi untuk peningkatan performa esok hari bi idznillah.";
                    }
                }
            }
            
            // Top performer dengan apresiasi santun
            if ($top_performer) {
                $insights[] = " Barakallahu fiik untuk {$top_performer} sebagai yang terbaik hari ini. Semoga menjadi inspirasi bagi yang lain.";
            }
            
            // CS above target dengan semangat
            if ($cs_above_target > 0) {
                $insights[] = " Alhamdulillah, {$cs_above_target} ustadz/ustadzah sudah melampaui harapan harian. Semoga yang lain bisa mengikuti jejak baik ini.";
            }
            
            // Trend analysis dengan bahasa islami
            if ($trend_percentage > 20) {
                $insights[] = " Masya Allah, trend menunjukkan peningkatan +{$trend_percentage}% dibanding kemarin. Pertahankan momentum baik ini dengan istiqomah.";
            } elseif ($trend_percentage > 0) {
                $insights[] = " Alhamdulillah ada peningkatan +{$trend_percentage}% dibanding kemarin. Mari kita terus tingkatkan ikhtiar dengan penuh tawakkal.";
            } elseif ($trend_percentage < -20) {
                $insights[] = " Ada penurunan {$trend_percentage}% dibanding kemarin. InsyaAllah dengan evaluasi dan perbaikan strategi, kita bisa bangkit lebih baik.";
            } elseif ($trend_percentage < 0) {
                $insights[] = " Trend menunjukkan sedikit penurunan {$trend_percentage}% dibanding kemarin. Mari optimalkan pendekatan dengan penuh semangat.";
            }
            
            $result = implode('', $insights);
            \Log::info('Fallback generated successfully', ['length' => strlen($result)]);
            return $result;
            
        } catch (\Exception $e) {
            \Log::error('FALLBACK INSIGHT EXCEPTION: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $data
            ]);
            return "Bismillah, data operasional sedang diproses. Sistem akan segera menampilkan ringkasan performa tim. Barakallahu fiikum.";
        }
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
        
        $prompt = "⚠️ CRITICAL RULES - WAJIB DIIKUTI:\n";
        $prompt .= "1. HARUS sebutkan NOMINAL JELAS dengan PENJELASAN KONTEKS\n";
        $prompt .= "2. DILARANG gunakan kata 'target', '%', atau angka persentase\n";
        $prompt .= "3. WAJIB jelaskan bahwa angka adalah RATA-RATA TIM (bukan per CS)\n";
        $prompt .= "4. Gunakan gaya bahasa AHLI DATA yang JELAS dan TERANG, bukan abstrak\n";
        $prompt .= "5. Tetap santun dengan kultur pondok pesantren\n\n";
        
        $prompt .= "Anda adalah AHLI DATA ANALYST untuk fundraising pondok pesantren. Sampaikan insight dengan:\n";
        $prompt .= "- JELAS dan DETAIL seperti seorang data scientist\n";
        $prompt .= "- TERANG maknanya, tidak membingungkan\n";
        $prompt .= "- SANTUN dengan bahasa islami\n";
        $prompt .= "- MEWAKILI profesionalisme ahli data\n\n";
        
        $prompt .= "PERIODE ANALISIS:\n";
        $prompt .= "- Tanggal: " . $periodInfo['start_date'] . " sampai " . $periodInfo['end_date'] . "\n";
        $prompt .= "- Hari kerja: " . $periodInfo['total_days'] . " hari (Senin-" . ($periodInfo['total_days'] == 5 ? "Jumat" : "Sabtu") . ")\n";
        $prompt .= "- Total CS aktif: " . $summary['active_cs_count'] . " ustadz/ustadzah\n\n";
        
        $prompt .= "DATA KINERJA TIM (" . $periodInfo['total_days'] . " HARI KERJA):\n";
        $prompt .= "- Rata-rata PEROLEHAN TIM per hari: Rp " . number_format($summary['avg_daily_revenue']) . "\n";
        $prompt .= "  (Catatan: Ini adalah total seluruh tim mengumpulkan per hari, bukan per CS)\n";
        $prompt .= "- Trend pertumbuhan: Naik Rp " . number_format($summary['avg_daily_revenue'] * ($summary['growth_rate']/100)) . " dari awal ke akhir periode\n";
        $prompt .= "- Metode analisis: Regresi linear (melihat seluruh data, bukan hanya hari pertama vs terakhir)\n";
        
        $prompt .= "\nTOP 7 CS PERFORMANCE (rata-rata harian dalam " . $periodInfo['total_days'] . " hari kerja):\n";
        foreach($csPatterns as $index => $cs) {
            // FIX: Gunakan active_days (hari CS aktif), bukan work_days_in_period (total hari kerja)
            // Contoh: Regina aktif 3 hari dari 5 hari kerja -> 1.515.096 / 3 = 505.032 (BENAR)
            //         Bukan 1.515.096 / 5 = 303.019 (SALAH)
            $dailyPerformance = $cs['total_revenue'] / max($cs['active_days'], 1);
            $prompt .= ($index + 1) . ". " . $cs['nama_cs'] . " (" . $cs['tim'] . "): Rp " . number_format($dailyPerformance) . "/hari\n";
        }
        
        if($teamAnalysis) {
            $prompt .= "\nTIM TERBAIK: " . $teamAnalysis['tim'] . " (efisiensi: Rp " . number_format($teamAnalysis['efficiency_score']) . "/CS per hari)\n";
        }
        
        if($timePatterns && $timePatterns['hour'] > 0) {
            $prompt .= "JAM PRODUKTIF: " . $timePatterns['hour'] . ":00-" . ($timePatterns['hour'] + 2) . ":00\n";
        }
        
        $prompt .= "\nINSTRUKSI WAJIB (Gaya Ahli Data + Kultur Pesantren):\n";
        $prompt .= "1. Kalimat PERTAMA: Jelaskan dengan DETAIL dan JELAS\n";
        $prompt .= "   - Sebutkan 'rata-rata perolehan TIM' (bukan per CS)\n";
        $prompt .= "   - Nominal: Rp " . number_format($summary['avg_daily_revenue']) . " per hari\n";
        $prompt .= "   - Konteks: Total seluruh tim dalam " . $periodInfo['total_days'] . " hari kerja\n";
        $prompt .= "2. Paragraf 2: Jelaskan TREND dengan data konkret\n";
        $prompt .= "   - Pola pertumbuhan: Naik konsisten atau fluktuatif\n";
        $prompt .= "   - Angka konkret: Dari Rp X ke Rp Y\n";
        $prompt .= "3. Paragraf 3: Apresiasi top performers dengan JELAS\n";
        $prompt .= "   - Sebutkan nama CS dan kontribusinya\n";
        $prompt .= "   - Gunakan bahasa santun dan tidak merendahkan yang lain\n";
        $prompt .= "4. Paragraf 4: Proyeksi dan motivasi\n";
        $prompt .= "   - Proyeksi realistis berdasarkan data\n";
        $prompt .= "   - Motivasi dengan tawakkal dan semangat\n";
        $prompt .= "5. Gaya bahasa:\n";
        $prompt .= "   - Formal seperti AHLI DATA tapi tetap hangat\n";
        $prompt .= "   - Islami: Alhamdulillah, Barakallahu, InsyaAllah, bi idznillah\n";
        $prompt .= "   - Panggilan: ustadz/ustadzah, antum\n";
        $prompt .= "   - JELAS, TERANG, tidak abstrak atau ambigu\n";
        $prompt .= "6. DILARANG:\n";
        $prompt .= "   - Kata 'target', '%', angka persentase\n";
        $prompt .= "   - Bahasa yang membingungkan atau menyesatkan\n";
        $prompt .= "   - Emoji atau bahasa casual\n\n";
        
        $prompt .= "CONTOH BENAR (Ahli Data + Kultur Pesantren):\n";
        $prompt .= "'Alhamdulillah, berdasarkan analisis data " . $periodInfo['total_days'] . " hari kerja (Senin-Jumat), tim fundraising kita mencatat rata-rata perolehan sebesar Rp " . number_format($summary['avg_daily_revenue']) . " per hari. Angka ini adalah total yang dikumpulkan seluruh tim setiap harinya, alhamdulillah menunjukkan trend yang konsisten meningkat dari hari ke hari.\n\n";
        $prompt .= "Masya Allah, kita patut bersyukur atas kontribusi signifikan dari Ustadz Halim, Ustadzah Regina, dan rekan-rekan lainnya yang telah berikhtiar dengan penuh amanah. Semoga Allah SWT membalas setiap usaha antum dengan pahala yang berlimpah.\n\n";
        $prompt .= "InsyaAllah, jika pola ini terus konsisten, proyeksi perolehan di akhir minggu kerja akan mencapai angka yang lebih baik lagi bi idznillah. Mari kita terus menjaga semangat gotong royong dan amanah dalam menjalankan tugas.'\n\n";
        
        $prompt .= "CONTOH SALAH:\n";
        $prompt .= "- 'performa cukup baik...' ❌ (tidak jelas, tidak sebutkan nominal)\n";
        $prompt .= "- 'rata-rata harian Rp 2,3jt' ❌ (tidak jelaskan ini rata-rata TIM atau per CS)\n";
        $prompt .= "- 'mencapai 85%...' ❌ (pakai persentase)\n";
        $prompt .= "- 'growth rate naik...' ❌ (abstrak, tidak konkret)\n\n";
        
        $prompt .= "Jawab langsung tanpa pembuka:";
        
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
    
    /**
     * ============================================
     * MONTHLY FORECASTING AI
     * ============================================
     */
    
    /**
     * Call Gemini API for MONTHLY forecasting insights
     */
    private function callGeminiAPIForMonthlyForecasting($data)
    {
        \Log::info('=== MONTHLY FORECASTING TO GEMINI ===');
        \Log::info('Current Month: ' . $data['current_month']['month']);
        \Log::info('Active CS: ' . $data['cs_activity_analysis']['active_count'] . '/' . $data['cs_activity_analysis']['total_cs']);
        \Log::info('MoM Growth: ' . $data['trend_analysis']['mom_growth'] . '%');
        
        try {
            $prompt = $this->buildMonthlyForecastingPrompt($data);
            
            $response = Http::timeout(25)->post($this->baseUrl . '?key=' . $this->apiKey, [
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
                    'maxOutputTokens' => 1500,
                ]
            ]);
            
            if ($response->successful()) {
                $result = $response->json();
                if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                    $generatedText = $result['candidates'][0]['content']['parts'][0]['text'];
                    \Log::info('MONTHLY FORECASTING AI RESPONSE: ' . $generatedText);
                    return $this->cleanupResponse($generatedText);
                }
            }
            
            // ADDITIVE: Detect quota exceeded (429) dan gunakan fallback yang lebih informatif
            if ($response->status() == 429) {
                \Log::warning('Monthly Forecasting: Quota exceeded, using enhanced fallback');
                return $this->getEnhancedMonthlyFallback($data);
            }
            
            \Log::warning('Gemini API failed for monthly forecasting', ['response' => $response->body()]);
            return $this->getMonthlyForecastingFallback($data);
            
        } catch (\Exception $e) {
            \Log::error('Gemini API error for monthly forecasting: ' . $e->getMessage());
            return $this->getMonthlyForecastingFallback($data);
        }
    }
    
    /**
     * Build prompt untuk monthly forecasting - Professional + Islamic
     */
    private function buildMonthlyForecastingPrompt($data)
    {
        $current = $data['current_month'];
        $last = $data['last_month'];
        $csActivity = $data['cs_activity_analysis'];
        $trend = $data['trend_analysis'];
        $coaching = $data['coaching_insights'];
        $period = $data['period_analysis'];
        
        $prompt = "⚠️ ATURAN WAJIB - HARUS DIIKUTI:\n";
        $prompt .= "1. HARUS JELAS dan DETAIL seperti ahli data scientist\n";
        $prompt .= "2. WAJIB sebutkan KONTEKS dan NOMINAL KONKRET\n";
        $prompt .= "3. DILARANG gunakan '%', 'target', atau jargon teknis\n";
        $prompt .= "4. Gunakan bahasa SANTUN dengan kultur pondok pesantren\n";
        $prompt .= "5. Fokus pada COACHING dan ACTIONABLE insights\n\n";
        
        $prompt .= "Anda adalah AHLI DATA ANALYST untuk fundraising pondok pesantren.\n\n";
        
        $prompt .= "=== DATA PERFORMA BULAN INI ===\n";
        $prompt .= "Bulan: " . $current['month'] . "\n";
        $prompt .= "Total perolehan: Rp " . number_format($current['total_revenue']) . "\n";
        $prompt .= "Hari aktif sejauh ini: " . $current['active_days'] . " hari (dari " . $period['days_so_far'] . " hari berjalan)\n";
        $prompt .= "Rata-rata perolehan TIM per hari: Rp " . number_format($current['avg_daily_revenue']) . "\n";
        $prompt .= "  (Catatan: Total seluruh tim per hari, bukan per CS)\n";
        $prompt .= "CS aktif bulan ini: " . $current['active_cs'] . " ustadz/ustadzah\n";
        $prompt .= "Total donatur unik: " . $current['unique_donors'] . " donatur\n\n";
        
        $prompt .= "=== PERBANDINGAN BULAN LALU ===\n";
        $prompt .= "Bulan lalu (" . $last['month'] . "): Rp " . number_format($last['total_revenue']) . " total\n";
        $prompt .= "Rata-rata harian bulan lalu: Rp " . number_format($last['avg_daily_revenue']) . "\n";
        $prompt .= "Pertumbuhan (Month-over-Month): " . ($trend['mom_growth'] > 0 ? "Naik" : "Turun") . " Rp " . number_format(abs($current['avg_daily_revenue'] - $last['avg_daily_revenue'])) . " per hari\n";
        $prompt .= "Trend: " . $trend['trend_direction'] . "\n\n";
        
        $prompt .= "=== ANALISIS AKTIVITAS CS ===\n";
        $prompt .= "Total CS terdaftar: " . $csActivity['total_cs'] . " CS\n";
        $prompt .= "Aktif konsisten: " . $csActivity['active_count'] . " CS (" . $csActivity['active_rate'] . "% dari total)\n";
        $prompt .= "Partial (tidak konsisten): " . $csActivity['partial_count'] . " CS\n";
        $prompt .= "Tidak aktif: " . $csActivity['inactive_count'] . " CS\n\n";
        
        if(isset($coaching['top_performers'])) {
            $prompt .= "=== TOP PERFORMERS BULAN INI ===\n";
            foreach($coaching['top_performers']['data'] as $i => $cs) {
                $prompt .= ($i+1) . ". " . $cs['nama_cs'] . " (" . $cs['tim'] . ")\n";
                $prompt .= "   Total: Rp " . number_format($cs['total_revenue']) . "\n";
                $prompt .= "   Rata-rata harian: Rp " . number_format($cs['avg_daily']) . "\n";
                $prompt .= "   Hari aktif: " . $cs['active_days'] . " hari (" . $cs['activity_rate'] . "%)\n";
            }
            $prompt .= "\n";
        }
        
        if(isset($coaching['partial_cs'])) {
            $prompt .= "=== CS YANG PERLU PENDAMPINGAN ===\n";
            $prompt .= "Jumlah: " . $coaching['partial_cs']['count'] . " CS\n";
            $prompt .= "Contoh: " . implode(', ', array_slice($coaching['partial_cs']['names'], 0, 3)) . "\n";
            $prompt .= "Insight: " . $coaching['partial_cs']['message'] . "\n\n";
        }
        
        if(isset($coaching['inactive_cs'])) {
            $prompt .= "=== CS TIDAK AKTIF ===\n";
            $prompt .= "Jumlah: " . $coaching['inactive_cs']['count'] . " CS\n";
            $prompt .= "Contoh: " . implode(', ', array_slice($coaching['inactive_cs']['names'], 0, 3)) . "\n";
            $prompt .= "Insight: " . $coaching['inactive_cs']['message'] . "\n\n";
        }
        
        $prompt .= "=== PROYEKSI BULAN DEPAN ===\n";
        $prompt .= "Berdasarkan trend 3 bulan: " . $trend['trend_direction'] . "\n";
        $prompt .= "Proyeksi rata-rata harian: Rp " . number_format($trend['projected_daily_avg_next_month']) . "\n";
        $prompt .= "Peningkatan yang dibutuhkan: Rp " . number_format($trend['required_increase']) . " per hari\n\n";
        
        $prompt .= "=== INSTRUKSI PENULISAN (WAJIB!) ===\n\n";
        $prompt .= "Tulis insight dalam 4 PARAGRAF dengan struktur:\n\n";
        
        $prompt .= "PARAGRAF 1 - EXECUTIVE SUMMARY (Monthly Performance):\n";
        $prompt .= "- Mulai dengan 'Alhamdulillah' atau 'Bismillah'\n";
        $prompt .= "- Sebutkan bulan, total perolehan, rata-rata harian TIM\n";
        $prompt .= "- WAJIB jelaskan 'rata-rata TIM per hari' artinya total seluruh tim\n";
        $prompt .= "- Bandingkan dengan bulan lalu (naik/turun berapa Rupiah)\n";
        $prompt .= "- Jangan gunakan %, gunakan nominal Rupiah\n";
        $prompt .= "Contoh: 'Alhamdulillah, di bulan " . $current['month'] . " tim fundraising kita mencatat total perolehan sebesar Rp " . number_format($current['total_revenue']) . ". Rata-rata perolehan tim per hari adalah Rp " . number_format($current['avg_daily_revenue']) . " - ini adalah total yang dikumpulkan seluruh tim setiap harinya. Dibandingkan bulan lalu, ada " . ($trend['mom_growth'] > 0 ? "peningkatan" : "penurunan") . " sebesar Rp " . number_format(abs($current['avg_daily_revenue'] - $last['avg_daily_revenue'])) . " per hari.'\n\n";
        
        $prompt .= "PARAGRAF 2 - APRESIASI TOP PERFORMERS:\n";
        $prompt .= "- Gunakan 'Masya Allah' untuk pembuka\n";
        $prompt .= "- Sebutkan nama CS dengan gelar ustadz/ustadzah\n";
        $prompt .= "- WAJIB sebutkan nominal rata-rata harian MEREKA (bukan tim)\n";
        $prompt .= "- Jelaskan kontribusi spesifik (total dan rata-rata)\n";
        $prompt .= "- Doa untuk mereka: 'Semoga Allah membalas...'\n";
        $prompt .= "- SOPAN, tidak merendahkan yang lain\n";
        $prompt .= "Contoh: 'Masya Allah, kita patut memberikan apresiasi kepada Ustadz/Ustadzah [NAMA] dengan rata-rata perolehan pribadi Rp [NOMINAL] per hari, yang berkontribusi sangat baik untuk capaian tim. Semoga Allah SWT membalas setiap usaha antum dengan pahala yang berlimpah.'\n\n";
        
        $prompt .= "PARAGRAF 3 - COACHING UNTUK CS PARTIAL/INACTIVE (Sopan & Supportive):\n";
        if($csActivity['partial_count'] > 0 || $csActivity['inactive_count'] > 0) {
            $prompt .= "- Gunakan bahasa SANGAT SOPAN dan SUPPORTIVE\n";
            $prompt .= "- JANGAN menyalahkan atau merendahkan\n";
            $prompt .= "- Fokus pada bantuan dan support, bukan kritik\n";
            $prompt .= "- Gunakan kata: 'InsyaAllah bisa lebih baik', 'mari kita bantu bersama'\n";
            if($csActivity['partial_count'] > 0) {
                $prompt .= "- Ada " . $csActivity['partial_count'] . " CS yang aktivitasnya belum konsisten\n";
            }
            if($csActivity['inactive_count'] > 0) {
                $prompt .= "- Ada " . $csActivity['inactive_count'] . " CS yang belum aktif bulan ini\n";
            }
            $prompt .= "Contoh: 'Untuk beberapa rekan yang aktivitasnya belum optimal bulan ini, InsyaAllah kita bisa saling support dan berbagi tips agar bisa mencapai potensi maksimal. Barakallahu, mungkin ada kendala yang bisa kita bantu selesaikan bersama. Mari kita jadikan ini momentum untuk saling menguatkan dan tumbuh bersama.'\n\n";
        } else {
            $prompt .= "- Jika semua CS aktif, apresiasi komitmen tim\n";
            $prompt .= "Contoh: 'Alhamdulillah, komitmen tim sangat baik dengan tingkat aktivitas yang tinggi. Semoga konsistensi ini terus terjaga.'\n\n";
        }
        
        $prompt .= "PARAGRAF 4 - PROYEKSI & MOTIVASI:\n";
        $prompt .= "- Proyeksi bulan depan berdasarkan data\n";
        $prompt .= "- JANGAN gunakan %, gunakan nominal Rupiah\n";
        $prompt .= "- Berikan motivasi dengan tawakkal\n";
        $prompt .= "- Gunakan: 'Bi idznillah', 'InsyaAllah'\n";
        $prompt .= "- Action items yang konkret dan achievable\n";
        $prompt .= "Contoh: 'Bi idznillah, jika konsistensi ini terus dijaga, proyeksi bulan depan bisa mencapai rata-rata Rp " . number_format($trend['projected_daily_avg_next_month']) . " per hari. InsyaAllah dengan sedikit peningkatan sebesar Rp " . number_format($trend['required_increase']) . " per hari, target ini bisa tercapai. Mari kita terus berdoa, berusaha, dan saling support dalam menjalankan amanah ini.'\n\n";
        
        $prompt .= "GAYA BAHASA:\n";
        $prompt .= "✓ Formal tapi hangat seperti data analyst yang paham kultur pesantren\n";
        $prompt .= "✓ Islami: Alhamdulillah, Masya Allah, Barakallahu, InsyaAllah, Bi idznillah\n";
        $prompt .= "✓ Panggilan: Ustadz/Ustadzah, antum, rekan-rekan\n";
        $prompt .= "✓ JELAS, DETAIL, KONKRET (nominal Rupiah, bukan %)\n";
        $prompt .= "✓ SOPAN untuk semua pihak (top performers maupun yang perlu coaching)\n";
        $prompt .= "✓ ACTIONABLE - ada langkah konkret yang bisa dilakukan\n\n";
        
        $prompt .= "DILARANG:\n";
        $prompt .= "✗ Persentase (%), gunakan nominal Rupiah\n";
        $prompt .= "✗ Kata 'target' - gunakan 'proyeksi', 'harapan', 'potensi'\n";
        $prompt .= "✗ Bahasa yang menyalahkan atau merendahkan\n";
        $prompt .= "✗ Bahasa teknis atau jargon yang membingungkan\n";
        $prompt .= "✗ Emoji atau bahasa casual\n";
        $prompt .= "✗ Angka yang tidak jelas konteksnya\n\n";
        
        $prompt .= "Tulis insight sekarang dengan mengikuti 4 paragraf di atas!\n";
        
        return $prompt;
    }
    
    /**
     * Fallback untuk monthly forecasting
     */
    private function getMonthlyForecastingFallback($data)
    {
        $current = $data['current_month'];
        return "Alhamdulillah, di bulan " . $current['month'] . " tim mencatat rata-rata perolehan sebesar Rp " . number_format($current['avg_daily_revenue']) . " per hari. AI insights sedang tidak tersedia. Silakan coba lagi dalam beberapa saat untuk analisis yang lebih detail.";
    }
    
    /**
     * ADDITIVE: Enhanced fallback untuk monthly forecasting dengan data lengkap
     */
    private function getEnhancedMonthlyFallback($data)
    {
        $current = $data['current_month'];
        $last = $data['last_month'];
        $csActivity = $data['cs_activity_analysis'];
        $coaching = $data['coaching_insights'];
        $trend = $data['trend_analysis'];
        
        $paragraphs = [];
        
        // PARAGRAF 1: Executive Summary
        $momChange = $current['avg_daily_revenue'] - $last['avg_daily_revenue'];
        $momDirection = $momChange > 0 ? "peningkatan" : "penurunan";
        
        $paragraphs[] = "Alhamdulillah, di bulan " . $current['month'] . " tim fundraising kita mencatat total perolehan sebesar Rp " . number_format($current['total_revenue']) . ". Rata-rata perolehan tim per hari adalah Rp " . number_format($current['avg_daily_revenue']) . " - ini adalah total yang dikumpulkan seluruh tim setiap harinya. Dibandingkan bulan lalu, ada " . $momDirection . " sebesar Rp " . number_format(abs($momChange)) . " per hari.";
        
        // PARAGRAF 2: Top Performers
        if (isset($coaching['top_performers']) && count($coaching['top_performers']['data']) > 0) {
            $topNames = [];
            foreach (array_slice($coaching['top_performers']['data'], 0, 3) as $cs) {
                $topNames[] = $cs['nama_cs'] . " dengan rata-rata Rp " . number_format($cs['avg_daily']) . " per hari";
            }
            $paragraphs[] = "Masya Allah, kita patut memberikan apresiasi kepada " . implode(', ', $topNames) . ". Semoga Allah SWT membalas setiap usaha antum dengan pahala yang berlimpah.";
        }
        
        // PARAGRAF 3: Coaching untuk Partial/Inactive
        if ($csActivity['partial_count'] > 0 || $csActivity['inactive_count'] > 0) {
            $needSupport = [];
            if ($csActivity['partial_count'] > 0) {
                $needSupport[] = $csActivity['partial_count'] . " CS yang aktivitasnya belum konsisten";
            }
            if ($csActivity['inactive_count'] > 0) {
                $needSupport[] = $csActivity['inactive_count'] . " CS yang belum aktif bulan ini";
            }
            $paragraphs[] = "Untuk " . implode(' dan ', $needSupport) . ", InsyaAllah kita bisa saling support dan berbagi tips agar bisa mencapai potensi maksimal. Barakallahu, mari kita jadikan ini momentum untuk saling menguatkan.";
        }
        
        // PARAGRAF 4: Proyeksi
        $paragraphs[] = "Bi idznillah, jika konsistensi ini terus dijaga, proyeksi bulan depan bisa mencapai rata-rata Rp " . number_format($trend['projected_daily_avg_next_month']) . " per hari. Mari kita terus berdoa, berusaha, dan saling support dalam menjalankan amanah ini.";
        
        return implode("\n\n", $paragraphs);
    }
}