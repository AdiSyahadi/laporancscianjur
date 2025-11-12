<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class GeminiInsightService
{
    private $apiKey;
    private $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent';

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
}