<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $userMessage = $request->input('message');
        
        if (empty($userMessage)) {
            return response()->json([
                'error' => 'Message is required'
            ], 400);
        }

        // Get real-time data from database
        $today = Carbon::today();
        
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

        // Get top 3 CS performances
        $topCS = DB::table('laporans')
            ->select(
                'nama_cs',
                DB::raw('SUM(jml_perolehan) as total_perolehan'),
                DB::raw('COUNT(DISTINCT no_hp) as jumlah_donatur')
            )
            ->whereDate('tanggal', $today)
            ->groupBy('nama_cs')
            ->orderByDesc('total_perolehan')
            ->limit(3)
            ->get();

        // Calculate average donation
        $avg_donasi = $jumlah_donatur > 0 ? round($total_donasi / $jumlah_donatur) : 0;

        // Prepare context for Gemini
        $context = "Kamu adalah AI Assistant untuk AB Barat, sebuah organisasi pengelola donasi. Berikut data real-time hari ini:\n\n";
        $context .= "STATISTIK HARI INI (" . $today->format('d F Y') . "):\n";
        $context .= "- Total Donasi: Rp " . number_format($total_donasi, 0, ',', '.') . "\n";
        $context .= "- Jumlah Donatur: " . $jumlah_donatur . " orang\n";
        $context .= "- CS Aktif: " . $jumlah_csAktif . " tim\n";
        $context .= "- Total Transaksi: " . $jumlah_donasi . " donasi\n";
        $context .= "- Rata-rata per Donatur: Rp " . number_format($avg_donasi, 0, ',', '.') . "\n\n";
        
        if ($topCS->isNotEmpty()) {
            $context .= "TOP 3 CS HARI INI:\n";
            foreach ($topCS as $index => $cs) {
                $context .= ($index + 1) . ". " . $cs->nama_cs . " - Rp " . number_format($cs->total_perolehan, 0, ',', '.') . " (" . $cs->jumlah_donatur . " donatur)\n";
            }
        }

        $context .= "\nTUGASMU:\n";
        $context .= "- Jawab pertanyaan user dengan ramah, profesional, dan natural\n";
        $context .= "- Gunakan data real-time di atas untuk memberikan insight\n";
        $context .= "- Berikan analisis singkat jika diminta\n";
        $context .= "- Gunakan emoji yang sesuai untuk membuat percakapan lebih hidup\n";
        $context .= "- Jika user bertanya di luar data yang tersedia, jelaskan dengan sopan bahwa kamu hanya bisa membantu dengan data donasi\n";
        $context .= "- Format angka dengan Rupiah (Rp) dan gunakan pemisah ribuan\n";
        $context .= "- Jawaban maksimal 3-4 paragraf, jangan terlalu panjang\n\n";

        // Call Gemini API
        try {
            $apiKey = env('GEMINI_API_KEY');
            
            $response = Http::timeout(30)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $context . "USER: " . $userMessage]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'topK' => 40,
                        'topP' => 0.95,
                        'maxOutputTokens' => 500,
                    ]
                ]
            );

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $aiResponse = $data['candidates'][0]['content']['parts'][0]['text'];
                    
                    return response()->json([
                        'success' => true,
                        'response' => $aiResponse,
                        'data' => [
                            'total_donasi' => $total_donasi,
                            'jumlah_donatur' => $jumlah_donatur,
                            'jumlah_csAktif' => $jumlah_csAktif,
                            'jumlah_donasi' => $jumlah_donasi
                        ]
                    ]);
                }
            }

            // Fallback response if API fails
            return response()->json([
                'success' => false,
                'response' => 'Maaf, saya sedang mengalami gangguan koneksi. Silakan coba lagi dalam beberapa saat. 🙏',
                'error' => 'API response invalid'
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'response' => 'Maaf, terjadi kesalahan sistem. Tim teknis kami sedang memperbaikinya. 🔧',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
