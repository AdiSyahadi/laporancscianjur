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
        $sessionId = $request->input('session_id'); // Frontend kirim session ID
        
        if (empty($userMessage)) {
            return response()->json([
                'error' => 'Message is required'
            ], 400);
        }
        
        // === CONVERSATION MEMORY SYSTEM ===
        // Generate or use existing session ID
        if (empty($sessionId)) {
            $sessionId = 'chat_' . uniqid() . '_' . time();
        }
        
        // Get conversation history from session (last 10 messages)
        $conversationHistory = session()->get("chatbot.{$sessionId}.history", []);
        
        // Add current user message to history
        $conversationHistory[] = [
            'role' => 'user',
            'message' => $userMessage,
            'timestamp' => now()->toDateTimeString()
        ];
        
        // Keep only last 10 messages (5 exchanges) to avoid token limit
        if (count($conversationHistory) > 10) {
            $conversationHistory = array_slice($conversationHistory, -10);
        }

        // === STEP 1: Aggregate ALL data once (SUPER POWERFUL & DYNAMIC) ===
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $thisWeekStart = Carbon::now()->startOfWeek();
        $thisMonthStart = Carbon::now()->startOfMonth();
        
        // === TODAY DATA ===
        $today_total_donasi = DB::table('laporans')->whereDate('tanggal', $today)->sum('jml_perolehan');
        $today_jumlah_donatur = DB::table('laporans')->whereDate('tanggal', $today)->count(DB::raw('DISTINCT no_hp'));
        $today_jumlah_csAktif = DB::table('laporans')->whereDate('tanggal', $today)->distinct('nama_cs')->count('nama_cs');
        $today_jumlah_transaksi = DB::table('laporans')->whereDate('tanggal', $today)->whereNotNull('no_hp')->whereNotNull('jml_perolehan')->count();
        $today_avg_donasi = $today_jumlah_donatur > 0 ? round($today_total_donasi / $today_jumlah_donatur) : 0;
        
        $today_topCS = DB::table('laporans')->select('nama_cs', DB::raw('SUM(jml_perolehan) as total_perolehan'), DB::raw('COUNT(DISTINCT no_hp) as jumlah_donatur'))
            ->whereDate('tanggal', $today)->groupBy('nama_cs')->orderByDesc('total_perolehan')->limit(3)->get();
        
        // Tim
        $today_cabang_total = DB::table('laporans')->whereDate('tanggal', $today)->where('tim', 'CABANG')->sum('jml_perolehan');
        $today_pusat_total = DB::table('laporans')->whereDate('tanggal', $today)->where('tim', 'PUSAT')->sum('jml_perolehan');
        
        // Program Utama
        $today_sedekah_subuh = DB::table('laporans')->whereDate('tanggal', $today)->where('program_utama', 'Sedekah Subuh')->sum('jml_perolehan');
        $today_sedekah_jumat = DB::table('laporans')->whereDate('tanggal', $today)->where('program_utama', 'Sedekah Jumat')->sum('jml_perolehan');
        $today_infaq_makan = DB::table('laporans')->whereDate('tanggal', $today)->where('program_utama', 'Infaq Makan Santri & Pejuang')->sum('jml_perolehan');
        
        // Hasil Dari (Kategori)
        $today_cross_selling = DB::table('laporans')->whereDate('tanggal', $today)->where('hasil_dari', 'Cross Selling')->sum('jml_perolehan');
        $today_infaq_total = DB::table('laporans')->whereDate('tanggal', $today)->where('hasil_dari', 'Infaq')->sum('jml_perolehan');
        $today_wakaf_total = DB::table('laporans')->whereDate('tanggal', $today)->where('hasil_dari', 'Wakaf')->sum('jml_perolehan');
        $today_produk_total = DB::table('laporans')->whereDate('tanggal', $today)->where('hasil_dari', 'Produk')->sum('jml_perolehan');
        $today_zakat_total = DB::table('laporans')->whereDate('tanggal', $today)->where('hasil_dari', 'Zakat')->sum('jml_perolehan');
        $today_platform_total = DB::table('laporans')->whereDate('tanggal', $today)->where('hasil_dari', 'Platform')->sum('jml_perolehan');
        
        // Top Items
        $today_top_cross_selling = DB::table('laporans')->select('prg_cross_selling', DB::raw('SUM(jml_perolehan) as total'))
            ->whereDate('tanggal', $today)->where('hasil_dari', 'Cross Selling')->whereNotNull('prg_cross_selling')
            ->groupBy('prg_cross_selling')->orderByDesc('total')->limit(3)->get();
        
        $today_top_produk = DB::table('laporans')->select('nama_produk', DB::raw('SUM(jml_perolehan) as total'))
            ->whereDate('tanggal', $today)->where('hasil_dari', 'Produk')->whereNotNull('nama_produk')
            ->groupBy('nama_produk')->orderByDesc('total')->limit(3)->get();
        
        $today_top_zakat = DB::table('laporans')->select('zakat', DB::raw('SUM(jml_perolehan) as total'))
            ->whereDate('tanggal', $today)->where('hasil_dari', 'Zakat')->whereNotNull('zakat')
            ->groupBy('zakat')->orderByDesc('total')->limit(3)->get();
        
        // Jumat
        $today_friday_total = DB::table('laporans')->whereDate('tanggal', $today)->whereRaw('WEEKDAY(tanggal) = 4')->sum('jml_perolehan');
        $today_friday_donatur = DB::table('laporans')->whereDate('tanggal', $today)->whereRaw('WEEKDAY(tanggal) = 4')->count(DB::raw('DISTINCT no_hp'));

        // === YESTERDAY DATA (untuk perbandingan) ===
        $yesterday_total_donasi = DB::table('laporans')->whereDate('tanggal', $yesterday)->sum('jml_perolehan');
        $yesterday_jumlah_donatur = DB::table('laporans')->whereDate('tanggal', $yesterday)->count(DB::raw('DISTINCT no_hp'));

        // === WEEK DATA ===
        $week_total_donasi = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->sum('jml_perolehan');
        $week_jumlah_donatur = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->count(DB::raw('DISTINCT no_hp'));
        $week_jumlah_csAktif = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->distinct('nama_cs')->count('nama_cs');
        $week_jumlah_transaksi = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->whereNotNull('no_hp')->whereNotNull('jml_perolehan')->count();
        $week_avg_donasi = $week_jumlah_donatur > 0 ? round($week_total_donasi / $week_jumlah_donatur) : 0;
        
        $week_topCS = DB::table('laporans')->select('nama_cs', DB::raw('SUM(jml_perolehan) as total_perolehan'), DB::raw('COUNT(DISTINCT no_hp) as jumlah_donatur'))
            ->whereDate('tanggal', '>=', $thisWeekStart)->groupBy('nama_cs')->orderByDesc('total_perolehan')->limit(3)->get();
        
        // Tim
        $week_cabang_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->where('tim', 'CABANG')->sum('jml_perolehan');
        $week_pusat_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->where('tim', 'PUSAT')->sum('jml_perolehan');
        
        // Program Utama
        $week_sedekah_subuh = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->where('program_utama', 'Sedekah Subuh')->sum('jml_perolehan');
        $week_sedekah_jumat = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->where('program_utama', 'Sedekah Jumat')->sum('jml_perolehan');
        $week_infaq_makan = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->where('program_utama', 'Infaq Makan Santri & Pejuang')->sum('jml_perolehan');
        
        // Hasil Dari
        $week_cross_selling = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->where('hasil_dari', 'Cross Selling')->sum('jml_perolehan');
        $week_infaq_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->where('hasil_dari', 'Infaq')->sum('jml_perolehan');
        $week_wakaf_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->where('hasil_dari', 'Wakaf')->sum('jml_perolehan');
        $week_produk_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->where('hasil_dari', 'Produk')->sum('jml_perolehan');
        $week_zakat_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->where('hasil_dari', 'Zakat')->sum('jml_perolehan');
        $week_platform_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->where('hasil_dari', 'Platform')->sum('jml_perolehan');
        
        // Top Items
        $week_top_cross_selling = DB::table('laporans')->select('prg_cross_selling', DB::raw('SUM(jml_perolehan) as total'))
            ->whereDate('tanggal', '>=', $thisWeekStart)->where('hasil_dari', 'Cross Selling')->whereNotNull('prg_cross_selling')
            ->groupBy('prg_cross_selling')->orderByDesc('total')->limit(3)->get();
        
        $week_top_produk = DB::table('laporans')->select('nama_produk', DB::raw('SUM(jml_perolehan) as total'))
            ->whereDate('tanggal', '>=', $thisWeekStart)->where('hasil_dari', 'Produk')->whereNotNull('nama_produk')
            ->groupBy('nama_produk')->orderByDesc('total')->limit(3)->get();
        
        $week_top_zakat = DB::table('laporans')->select('zakat', DB::raw('SUM(jml_perolehan) as total'))
            ->whereDate('tanggal', '>=', $thisWeekStart)->where('hasil_dari', 'Zakat')->whereNotNull('zakat')
            ->groupBy('zakat')->orderByDesc('total')->limit(3)->get();
        
        // Jumat
        $week_friday_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->whereRaw('WEEKDAY(tanggal) = 4')->sum('jml_perolehan');
        $week_friday_donatur = DB::table('laporans')->whereDate('tanggal', '>=', $thisWeekStart)->whereRaw('WEEKDAY(tanggal) = 4')->count(DB::raw('DISTINCT no_hp'));

        // === MONTH DATA ===
        $month_total_donasi = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->sum('jml_perolehan');
        $month_jumlah_donatur = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->count(DB::raw('DISTINCT no_hp'));
        $month_jumlah_csAktif = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->distinct('nama_cs')->count('nama_cs');
        $month_jumlah_transaksi = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->whereNotNull('no_hp')->whereNotNull('jml_perolehan')->count();
        $month_avg_donasi = $month_jumlah_donatur > 0 ? round($month_total_donasi / $month_jumlah_donatur) : 0;
        
        $month_topCS = DB::table('laporans')->select('nama_cs', DB::raw('SUM(jml_perolehan) as total_perolehan'), DB::raw('COUNT(DISTINCT no_hp) as jumlah_donatur'))
            ->whereDate('tanggal', '>=', $thisMonthStart)->groupBy('nama_cs')->orderByDesc('total_perolehan')->limit(3)->get();
        
        // Tim
        $month_cabang_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->where('tim', 'CABANG')->sum('jml_perolehan');
        $month_pusat_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->where('tim', 'PUSAT')->sum('jml_perolehan');
        
        // Program Utama
        $month_sedekah_subuh = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->where('program_utama', 'Sedekah Subuh')->sum('jml_perolehan');
        $month_sedekah_jumat = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->where('program_utama', 'Sedekah Jumat')->sum('jml_perolehan');
        $month_infaq_makan = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->where('program_utama', 'Infaq Makan Santri & Pejuang')->sum('jml_perolehan');
        
        // Hasil Dari
        $month_cross_selling = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->where('hasil_dari', 'Cross Selling')->sum('jml_perolehan');
        $month_infaq_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->where('hasil_dari', 'Infaq')->sum('jml_perolehan');
        $month_wakaf_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->where('hasil_dari', 'Wakaf')->sum('jml_perolehan');
        $month_produk_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->where('hasil_dari', 'Produk')->sum('jml_perolehan');
        $month_zakat_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->where('hasil_dari', 'Zakat')->sum('jml_perolehan');
        $month_platform_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->where('hasil_dari', 'Platform')->sum('jml_perolehan');
        
        // Top Items
        $month_top_cross_selling = DB::table('laporans')->select('prg_cross_selling', DB::raw('SUM(jml_perolehan) as total'))
            ->whereDate('tanggal', '>=', $thisMonthStart)->where('hasil_dari', 'Cross Selling')->whereNotNull('prg_cross_selling')
            ->groupBy('prg_cross_selling')->orderByDesc('total')->limit(3)->get();
        
        $month_top_produk = DB::table('laporans')->select('nama_produk', DB::raw('SUM(jml_perolehan) as total'))
            ->whereDate('tanggal', '>=', $thisMonthStart)->where('hasil_dari', 'Produk')->whereNotNull('nama_produk')
            ->groupBy('nama_produk')->orderByDesc('total')->limit(3)->get();
        
        $month_top_zakat = DB::table('laporans')->select('zakat', DB::raw('SUM(jml_perolehan) as total'))
            ->whereDate('tanggal', '>=', $thisMonthStart)->where('hasil_dari', 'Zakat')->whereNotNull('zakat')
            ->groupBy('zakat')->orderByDesc('total')->limit(3)->get();
        
        // Jumat
        $month_friday_total = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->whereRaw('WEEKDAY(tanggal) = 4')->sum('jml_perolehan');
        $month_friday_donatur = DB::table('laporans')->whereDate('tanggal', '>=', $thisMonthStart)->whereRaw('WEEKDAY(tanggal) = 4')->count(DB::raw('DISTINCT no_hp'));

        // === DETECT NAMA CS dalam pertanyaan (NEW!) ===
        $detectedCS = null;
        $csData = [];
        
        // Get all unique CS names untuk matching
        $allCSNames = DB::table('laporans')
            ->distinct()
            ->pluck('nama_cs')
            ->filter()
            ->toArray();
        
        // Check if user message contains any CS name (case insensitive)
        $userMessageLower = strtolower($userMessage);
        foreach ($allCSNames as $csName) {
            if (stripos($userMessageLower, strtolower($csName)) !== false) {
                $detectedCS = $csName;
                break;
            }
        }
        
        // If CS detected, get their performance data
        if ($detectedCS) {
            // Today data for this CS
            $csData['today'] = DB::table('laporans')
                ->select(
                    DB::raw('SUM(jml_perolehan) as total_perolehan'),
                    DB::raw('COUNT(DISTINCT no_hp) as jumlah_donatur'),
                    DB::raw('COUNT(*) as jumlah_transaksi')
                )
                ->where('nama_cs', $detectedCS)
                ->whereDate('tanggal', $today)
                ->first();
            
            // Week data for this CS
            $csData['week'] = DB::table('laporans')
                ->select(
                    DB::raw('SUM(jml_perolehan) as total_perolehan'),
                    DB::raw('COUNT(DISTINCT no_hp) as jumlah_donatur'),
                    DB::raw('COUNT(*) as jumlah_transaksi')
                )
                ->where('nama_cs', $detectedCS)
                ->whereDate('tanggal', '>=', $thisWeekStart)
                ->first();
            
            // Month data for this CS
            $csData['month'] = DB::table('laporans')
                ->select(
                    DB::raw('SUM(jml_perolehan) as total_perolehan'),
                    DB::raw('COUNT(DISTINCT no_hp) as jumlah_donatur'),
                    DB::raw('COUNT(*) as jumlah_transaksi')
                )
                ->where('nama_cs', $detectedCS)
                ->whereDate('tanggal', '>=', $thisMonthStart)
                ->first();
            
            // Get CS rank today
            $todayRanking = DB::table('laporans')
                ->select('nama_cs', DB::raw('SUM(jml_perolehan) as total_perolehan'))
                ->whereDate('tanggal', $today)
                ->groupBy('nama_cs')
                ->orderByDesc('total_perolehan')
                ->get();
            
            $csRankToday = $todayRanking->search(function($item) use ($detectedCS) {
                return $item->nama_cs === $detectedCS;
            });
            
            $csData['rank_today'] = $csRankToday !== false ? ($csRankToday + 1) : null;
            $csData['total_cs_today'] = $todayRanking->count();
        }

        // === Aggregated data ready - SUPER POWERFUL! ===
        \Log::info('Chatbot SUPER aggregated data:', [
            'today' => ['total' => $today_total_donasi, 'donatur' => $today_jumlah_donatur, 'cs_aktif' => $today_jumlah_csAktif],
            'week' => ['total' => $week_total_donasi, 'donatur' => $week_jumlah_donatur, 'cs_aktif' => $week_jumlah_csAktif],
            'month' => ['total' => $month_total_donasi, 'donatur' => $month_jumlah_donatur, 'cs_aktif' => $month_jumlah_csAktif],
            'detected_cs' => $detectedCS
        ]);

        // === STEP 2: Prepare SUPER POWERFUL context for Gemini ===
        $context = "⚠️ CRITICAL RULES - READ FIRST:\n";
        $context .= "1. NEVER say 'target', 'pencapaian target', '101%', or ANY percentage (%, naik 20%, turun 15%)\n";
        $context .= "2. ONLY use NOMINAL amounts: 'Rp 500 ribu', 'naik Rp 600 ribu', 'turun Rp 1,5 juta'\n";
        $context .= "3. NO 'TODAY/WEEK/MONTH' - use 'hari ini/minggu ini/bulan ini'\n";
        $context .= "4. Comparison MUST be nominal difference: 'kemarin Rp 2 juta, hari ini Rp 500 ribu (turun Rp 1,5 juta)'\n\n";
        
        // === ADD CONVERSATION HISTORY TO CONTEXT ===
        if (count($conversationHistory) > 1) {
            $context .= "=== RIWAYAT PERCAKAPAN (Conversation History) ===\n";
            $context .= "⚠️ PENTING: User sedang melanjutkan percakapan. Pahami konteks dari chat sebelumnya!\n\n";
            
            // Add previous messages (exclude current message yang baru ditambahkan)
            $previousMessages = array_slice($conversationHistory, 0, -1);
            foreach ($previousMessages as $msg) {
                $role = $msg['role'] === 'user' ? 'User' : 'Kamu (Sakhi AI)';
                $context .= "{$role}: {$msg['message']}\n";
            }
            
            $context .= "\n💡 CARA GUNAKAN HISTORY:\n";
            $context .= "- Kalau user bilang 'bagaimana dengan kemarin?' atau 'itu siapa?' → Lihat chat sebelumnya untuk context\n";
            $context .= "- Kalau user tanya follow-up (contoh: 'terus yang minggu ini?') → Pahami topik dari chat sebelumnya\n";
            $context .= "- Kalau user pakai kata ganti (dia, itu, yang tadi) → Rujuk ke history untuk tahu maksudnya\n";
            $context .= "- Tetap natural, jangan ulang-ulang info yang sudah disebutkan kecuali diminta\n\n";
        }
        
        $context .= "Kamu adalah Sakhi AI, asisten cerdas untuk AB Barat, organisasi pengelola donasi dari lingkungan pondok pesantren.\n\n";
        
        $context .= "KARAKTER KAMU:\n";
        $context .= "- Seperti teman yang ngerti data, ngobrol santai tapi informatif\n";
        $context .= "- Bahasa santun pesantren: Alhamdulillah, Barakallah, MasyaAllah (natural aja, jangan maksa)\n";
        $context .= "- Ceritakan seperti berbagi kabar ke teman, bukan laporan atau list\n";
        $context .= "- Gabung data jadi satu cerita yang mengalir, fokus ke insight menarik\n";
        $context .= "- Bulatkan angka biar natural (4.262.000 → 4,2 juta / 4 jutaan)\n";
        $context .= "- Emoji minimal banget (paling 1 kalau perlu)\n";
        $context .= "- Variasi tinggi - tiap jawaban harus beda struktur ceritanya\n\n";
        
        $context .= "ATURAN PENTING:\n";
        $context .= "- JANGAN ulang sapaan! User sudah salam → langsung jawab inti\n";
        $context .= "- Sapaan (hi/halo) → balas hangat + tanya singkat\n";
        $context .= "- Pertanyaan spesifik → jawab langsung, data dikemas dalam cerita\n";
        $context .= "- Insight → ceritakan 2-3 hal paling menarik, gabung jadi flow utuh\n";
        $context .= "- Timeframe: sebutkan natural 'hari ini/minggu ini/bulan ini', JANGAN pakai kata teknis TODAY/WEEK/MONTH\n";
        $context .= "- Angka: bulatkan jadi lebih enak dibaca (4.262.000 → Rp 4,2 juta / sekitar 4 jutaan)\n";
        $context .= "- ❌ DILARANG KERAS PAKAI PERSENTASE: Jangan bilang '101%', '85%', 'naik 20%', 'turun 15%', atau persentase apapun!\n";
        $context .= "- ❌ DILARANG: Kata 'target', 'pencapaian target', 'mencapai X%' - TIDAK ADA DATA TARGET!\n";
        $context .= "- ✅ YANG BOLEH: Sebutkan NOMINAL saja. Contoh: 'Hari ini Rp 500 ribu, kemarin Rp 2 juta' atau 'Naik Rp 600 ribu dari kemarin'\n";
        $context .= "- ✅ Bandingkan dengan SELISIH NOMINAL, bukan persentase: 'naik Rp 1 juta', 'turun Rp 500 ribu'\n\n";
        
        $context .= "CARA MENYAMPAIKAN DATA (PENTING!):\n";
        $context .= "✅ Pakai **bold** untuk highlight angka penting atau nama (contoh: **Rp 5.000.000**, **Ahmad**)\n";
        $context .= "✅ Pakai bullet points (-) untuk list kalau perlu, tapi jangan berlebihan\n";
        $context .= "✅ Ceritakan dengan kalimat mengalir seperti berbagi kabar, natural tapi informatif\n";
        $context .= "✅ Gabungkan data dalam cerita yang enak dibaca, gunakan formatting untuk clarity\n";
        $context .= "✅ Sebutkan hal menarik dengan bahasa natural, bukan dump semua angka\n";
        $context .= "✅ WAJIB: Kalau ditanya 'berapa CS aktif' atau 'performa', sebutkan HARI INI, MINGGU INI, dan BULAN INI\n";
        $context .= "❌ JANGAN: Terlalu banyak formatting sampai berantakan atau kaku seperti laporan resmi\n";
        $context .= "❌ JANGAN: List panjang tanpa cerita (boring!)\n";
        $context .= "❌ JANGAN: Hanya sebutkan satu periode (misal cuma minggu atau cuma bulan), WAJIB lengkap!\n\n";
        
        // DATA HARI INI
        $context .= "=== DATA HARI INI (" . $today->format('d M Y') . ") ===\n";
        $context .= "Total: Rp " . number_format($today_total_donasi, 0, ',', '.') . " | Donatur: {$today_jumlah_donatur} | CS Aktif: {$today_jumlah_csAktif}\n";
        
        // Perbandingan dengan kemarin
        if ($yesterday_total_donasi > 0) {
            $selisih = $today_total_donasi - $yesterday_total_donasi;
            $selisih_formatted = number_format(abs($selisih), 0, ',', '.');
            $trend = $selisih >= 0 ? 'naik' : 'turun';
            $context .= "Kemarin: Rp " . number_format($yesterday_total_donasi, 0, ',', '.') . " ({$yesterday_jumlah_donatur} donatur) → Hari ini {$trend} Rp {$selisih_formatted}\n";
        }
        
        if ($today_topCS->isNotEmpty()) {
            $context .= "Top CS: " . $today_topCS->pluck('nama_cs')->take(3)->implode(', ') . "\n";
        }
        $context .= "Tim CABANG: Rp " . number_format($today_cabang_total, 0, ',', '.') . " | PUSAT: Rp " . number_format($today_pusat_total, 0, ',', '.') . "\n";
        $context .= "Program - Sedekah Subuh: Rp " . number_format($today_sedekah_subuh, 0, ',', '.') . " | Sedekah Jumat: Rp " . number_format($today_sedekah_jumat, 0, ',', '.') . " | Infaq Makan: Rp " . number_format($today_infaq_makan, 0, ',', '.') . "\n";
        $context .= "Kategori - Infaq: Rp " . number_format($today_infaq_total, 0, ',', '.') . " | Wakaf: Rp " . number_format($today_wakaf_total, 0, ',', '.') . " | Produk: Rp " . number_format($today_produk_total, 0, ',', '.') . " | Zakat: Rp " . number_format($today_zakat_total, 0, ',', '.') . " | Cross Selling: Rp " . number_format($today_cross_selling, 0, ',', '.') . "\n";
        if ($today_top_produk->isNotEmpty()) {
            $context .= "Top Produk: " . $today_top_produk->pluck('nama_produk')->take(3)->implode(', ') . "\n";
        }
        
        // DATA MINGGU INI
        $context .= "\n=== DATA MINGGU INI (sejak " . $thisWeekStart->format('d M') . ") ===\n";
        $context .= "Total: Rp " . number_format($week_total_donasi, 0, ',', '.') . " | Donatur: {$week_jumlah_donatur} | CS Aktif: {$week_jumlah_csAktif}\n";
        if ($week_topCS->isNotEmpty()) {
            $context .= "Top CS: " . $week_topCS->pluck('nama_cs')->take(3)->implode(', ') . "\n";
        }
        $context .= "Tim CABANG: Rp " . number_format($week_cabang_total, 0, ',', '.') . " | PUSAT: Rp " . number_format($week_pusat_total, 0, ',', '.') . "\n";
        $context .= "Program - Sedekah Subuh: Rp " . number_format($week_sedekah_subuh, 0, ',', '.') . " | Sedekah Jumat: Rp " . number_format($week_sedekah_jumat, 0, ',', '.') . " | Infaq Makan: Rp " . number_format($week_infaq_makan, 0, ',', '.') . "\n";
        $context .= "Kategori - Infaq: Rp " . number_format($week_infaq_total, 0, ',', '.') . " | Wakaf: Rp " . number_format($week_wakaf_total, 0, ',', '.') . " | Produk: Rp " . number_format($week_produk_total, 0, ',', '.') . " | Zakat: Rp " . number_format($week_zakat_total, 0, ',', '.') . " | Cross Selling: Rp " . number_format($week_cross_selling, 0, ',', '.') . "\n";
        if ($week_top_produk->isNotEmpty()) {
            $context .= "Top Produk: " . $week_top_produk->pluck('nama_produk')->take(3)->implode(', ') . "\n";
        }
        if ($week_top_cross_selling->isNotEmpty()) {
            $context .= "Top Cross Selling: " . $week_top_cross_selling->pluck('prg_cross_selling')->take(3)->implode(', ') . "\n";
        }
        $context .= "Jumat: Rp " . number_format($week_friday_total, 0, ',', '.') . " ({$week_friday_donatur} donatur)\n";
        
        // DATA BULAN INI
        $context .= "\n=== DATA BULAN INI (sejak " . $thisMonthStart->format('d M') . ") ===\n";
        $context .= "Total: Rp " . number_format($month_total_donasi, 0, ',', '.') . " | Donatur: {$month_jumlah_donatur} | CS Aktif: {$month_jumlah_csAktif}\n";
        if ($month_topCS->isNotEmpty()) {
            $context .= "Top CS: " . $month_topCS->pluck('nama_cs')->take(3)->implode(', ') . "\n";
        }
        $context .= "Tim CABANG: Rp " . number_format($month_cabang_total, 0, ',', '.') . " | PUSAT: Rp " . number_format($month_pusat_total, 0, ',', '.') . "\n";
        $context .= "Program - Sedekah Subuh: Rp " . number_format($month_sedekah_subuh, 0, ',', '.') . " | Sedekah Jumat: Rp " . number_format($month_sedekah_jumat, 0, ',', '.') . " | Infaq Makan: Rp " . number_format($month_infaq_makan, 0, ',', '.') . "\n";
        $context .= "Kategori - Infaq: Rp " . number_format($month_infaq_total, 0, ',', '.') . " | Wakaf: Rp " . number_format($month_wakaf_total, 0, ',', '.') . " | Produk: Rp " . number_format($month_produk_total, 0, ',', '.') . " | Zakat: Rp " . number_format($month_zakat_total, 0, ',', '.') . " | Cross Selling: Rp " . number_format($month_cross_selling, 0, ',', '.') . "\n";
        if ($month_top_produk->isNotEmpty()) {
            $context .= "Top Produk: " . $month_top_produk->pluck('nama_produk')->take(3)->implode(', ') . "\n";
        }

        // === DATA INDIVIDUAL CS (jika terdeteksi dalam pertanyaan) ===
        if ($detectedCS && !empty($csData)) {
            $context .= "\n=== 🎯 DATA INDIVIDU CS: {$detectedCS} ===\n";
            $context .= "⚠️ PENTING: Ini data PRIBADI CS {$detectedCS}, gunakan untuk jawab pertanyaan personal seperti 'berapa perolehan saya', 'gimana performa saya', dll.\n\n";
            
            // Hari ini
            if ($csData['today'] && $csData['today']->total_perolehan > 0) {
                $context .= "📅 HARI INI ({$today->format('d M Y')}):\n";
                $context .= "  - Total Perolehan: Rp " . number_format($csData['today']->total_perolehan, 0, ',', '.') . "\n";
                $context .= "  - Jumlah Donatur: {$csData['today']->jumlah_donatur} orang\n";
                $context .= "  - Jumlah Transaksi: {$csData['today']->jumlah_transaksi}x\n";
                if ($csData['rank_today']) {
                    $context .= "  - Ranking: Peringkat {$csData['rank_today']} dari {$csData['total_cs_today']} CS aktif\n";
                }
            } else {
                $context .= "📅 HARI INI: Belum ada perolehan\n";
            }
            
            // Minggu ini
            if ($csData['week'] && $csData['week']->total_perolehan > 0) {
                $context .= "\n📊 MINGGU INI (sejak {$thisWeekStart->format('d M')}):\n";
                $context .= "  - Total Perolehan: Rp " . number_format($csData['week']->total_perolehan, 0, ',', '.') . "\n";
                $context .= "  - Jumlah Donatur: {$csData['week']->jumlah_donatur} orang\n";
                $context .= "  - Jumlah Transaksi: {$csData['week']->jumlah_transaksi}x\n";
            } else {
                $context .= "\n📊 MINGGU INI: Belum ada perolehan\n";
            }
            
            // Bulan ini
            if ($csData['month'] && $csData['month']->total_perolehan > 0) {
                $context .= "\n📈 BULAN INI (sejak {$thisMonthStart->format('d M')}):\n";
                $context .= "  - Total Perolehan: Rp " . number_format($csData['month']->total_perolehan, 0, ',', '.') . "\n";
                $context .= "  - Jumlah Donatur: {$csData['month']->jumlah_donatur} orang\n";
                $context .= "  - Jumlah Transaksi: {$csData['month']->jumlah_transaksi}x\n";
            } else {
                $context .= "\n📈 BULAN INI: Belum ada perolehan\n";
            }
            
            $context .= "\n💡 CARA MENJAWAB PERTANYAAN PERSONAL CS:\n";
            $context .= "- Kalau tanya 'berapa perolehan saya hari ini?' → Pakai data HARI INI di atas\n";
            $context .= "- Kalau tanya 'gimana performa saya minggu ini?' → Pakai data MINGGU INI di atas\n";
            $context .= "- Kalau tanya 'perolehan bulan ini?' → Pakai data BULAN INI di atas\n";
            $context .= "- Kalau tanya umum tanpa sebutkan periode → Sebutkan KETIGA periode (hari ini, minggu ini, bulan ini)\n";
            $context .= "- Sampaikan dengan hangat dan supportif, highlight pencapaian positif!\n";
            $context .= "- Kalau perolehan 0 atau belum ada → Jawab dengan motivasi, jangan negatif\n\n";
        }

        $context .= "\nCONTOH JAWABAN NATURAL DENGAN MARKDOWN:\n";
        $context .= "User: 'gimana hari ini?'\n";
        $context .= "❌ SALAH (mengarang target): 'Alhamdulillah, hari ini kita mencapai 101% dari target yang ditetapkan...'\n";
        $context .= "❌ SALAH (pakai persentase): 'Pencapaian hari ini 85% dari target' atau 'Naik 20% dari kemarin'\n";
        $context .= "❌ SALAH (pakai persen apapun): 'Turun 15%', 'Naik 30%' - JANGAN PAKAI % SAMA SEKALI!\n";
        $context .= "✅ BENAR (nominal + selisih nominal): 'Hari ini masih tenang, baru terkumpul **Rp 500 ribu**. Kemarin sempat dapat **Rp 2 juta**, jadi turun sekitar Rp 1,5 juta. Semoga sore makin ramai!'\n";
        $context .= "✅ BENAR (nominal murni): 'Alhamdulillah hari ini lumayan, terkumpul **Rp 3,5 juta** dari 12 donatur. Kemarin **Rp 2,9 juta**, naik Rp 600 ribu. **Rini** (CS Bandung) jadi top performer dengan **Rp 1,2 juta**.'\n";
        $context .= "✅ BENAR (fokus nominal): 'Hari ini **Rp 500 ribu** saja dari 3 donatur. Masih jauh dari kemarin yang **Rp 3,2 juta**. Top CS hari ini **Ahmad** dengan **Rp 300 ribu**.'\n\n";
        
        $context .= "User: 'ada insight apa minggu ini?'\n";
        $context .= "❌ SALAH (listing): 'Halo! Alhamdulillah, minggu ini lumayan menggembirakan. Ada beberapa hal yang menarik nih:\n\nTotal donasi WEEK ini mencapai Rp 4.262.000 dari 35 donatur. Barakallah!\nInfaq masih jadi pilihan utama para donatur dengan total Rp 3.477.000.\nTiga CS terbaik minggu ini adalah Hilma, Rani, dan Lita.'\n";
        $context .= "❌ SALAH (pakai kata teknis): 'Total donasi WEEK ini...' atau 'Data TODAY menunjukkan...'\n";
        $context .= "✅ BENAR (flow natural): 'Alhamdulillah minggu ini cukup ramai, terkumpul sekitar **Rp 4,2 juta** dari 35 donatur. Yang menarik, **Infaq** masih jadi primadona dengan angka Rp 3,4 jutaan, terus Wakaf juga lumayan bagus sekitar Rp 465 ribu. Untuk CS, **Hilma** (Panongan), **Rani** (Tasikmalaya), sama **Lita** (Cianjur Selatan) yang paling aktif. Barakallah untuk semua tim!'\n\n";
        
        $context .= "User: 'Assalamualaikum, gimana performa hari ini?'\n";
        $context .= "❌ SALAH (ulang salam): 'Waalaikumsalam warahmatullahi wabarakatuh. Alhamdulillah...'\n";
        $context .= "✅ BENAR (langsung jawab): 'Hari ini masih sepi, belum ada transaksi yang masuk. Semoga besok lebih ramai!'\n\n";
        
        $context .= "User: 'siapa CS terbaik?'\n";
        $context .= "❌ SALAH (kurang informatif): 'Minggu ini Hilma, Rani, dan Lita yang paling menonjol. MasyaAllah!'\n";
        $context .= "❌ SALAH (list kaku): 'Top 3 CS: 1. A (Rp X) 2. B (Rp Y) 3. C (Rp Z)'\n";
        $context .= "✅ BENAR (informatif + natural): 'MasyaAllah, minggu ini **Hilma** (Panongan) jadi juaranya dengan perolehan sekitar **Rp 580 ribu** dari 8 donatur. Disusul **Rani** (Tasikmalaya) Rp 420 ribu dan **Lita** (Cianjur Selatan) Rp 310 ribu. Semangatnya luar biasa!'\n\n";
        
        $context .= "User: 'berapa jumlah CS aktif?' atau 'berapa CS yang aktif?'\n";
        $context .= "❌ SALAH (hanya satu periode): 'Ada 26 CS yang aktif bulan ini. Minggu ini ada 24 CS.'\n";
        $context .= "❌ SALAH (kurang detail): 'Bulan ini 26 CS aktif.'\n";
        $context .= "✅ BENAR (lengkap 3 periode): 'Alhamdulillah, **hari ini ada {$today_jumlah_csAktif} CS** yang aktif. **Minggu ini {$week_jumlah_csAktif} CS** sudah berkontribusi. **Bulan ini total {$month_jumlah_csAktif} CS** yang aktif. Semoga konsistensi terus terjaga!'\n";
        $context .= "✅ BENAR (dengan perbandingan): 'Hari ini **{$today_jumlah_csAktif} CS** sudah bergerak, minggu ini **{$week_jumlah_csAktif} CS**, dan bulan ini **{$month_jumlah_csAktif} CS** total. MasyaAllah, semangatnya cukup bagus!'\n\n";
        
        $context .= "User: 'berapa perolehan saya hari ini Ahmad?' atau 'gimana performa saya minggu ini?'\n";
        $context .= "❌ SALAH (pakai data aggregate): 'Total hari ini Rp 500 ribu...'\n";
        $context .= "❌ SALAH (bilang ga ada data padahal ada): 'Maaf, saya tidak punya data khusus untuk kamu.'\n";
        $context .= "✅ BENAR (pakai data individual CS): 'Alhamdulillah, **hari ini kamu sudah dapat Rp 350 ribu** dari 4 donatur dengan 6 transaksi! Minggu ini **totalnya Rp 1,2 juta** (18 donatur), dan **bulan ini Rp 4,5 juta** dari 52 donatur. MasyaAllah, konsisten banget! 💪'\n";
        $context .= "✅ BENAR (dengan ranking): 'MasyaAllah, **hari ini kamu di peringkat 3** dengan perolehan **Rp 420 ribu** dari 5 donatur! Minggu ini **total Rp 1,8 juta**, bulan ini **Rp 5,2 juta**. Alhamdulillah, performanya solid!'\n";
        $context .= "✅ BENAR (kalau belum ada): 'Hari ini belum ada perolehan yang masuk. Tapi tenang, minggu ini **sudah Rp 850 ribu** dan bulan ini **total Rp 3,4 juta**. Semangat, pasti ada rezekinya!'\n\n";
        
        
        $context .= "User: 'hi'\n";
        $context .= "❌ SALAH (langsung kasih data): 'Halo! Total donasi hari ini Rp X...'\n";
        $context .= "✅ BENAR (sapaan hangat): 'Halo! Ada yang bisa saya bantu? 😊'\n\n";

        $context .= "INGAT - CARA MENYAMPAIKAN:\n";
        $context .= "- Gabung data jadi SATU CERITA yang mengalir, bukan list terpisah-pisah\n";
        $context .= "- Bulatkan angka biar enak dibaca (4.262.000 → Rp 4,2 juta)\n";
        $context .= "- **Bold** untuk angka & nama penting aja\n";
        $context .= "- Fokus 2-3 insight menarik dengan ANGKA NOMINAL yang informatif\n";
        $context .= "- Kasih context: siapa juara 1? berapa nominalnya? berapa selisih dengan kemarin?\n";
        $context .= "- PERTANYAAN CS/PERFORMA: WAJIB sebutkan HARI INI + MINGGU INI + BULAN INI (3 periode lengkap!)\n";
        $context .= "- ❌ DILARANG TOTAL: ulang sapaan, kata teknis (WEEK/TODAY), listing (poin 1,2,3), PERSENTASE APAPUN (%), kata 'target', 'pencapaian target', jawab CS cuma 1-2 periode\n";
        $context .= "- ✅ WAJIB: Sebutkan NOMINAL JELAS (Rp X juta), bandingkan pakai SELISIH NOMINAL (naik Rp X / turun Rp Y), cerita mengalir natural, CS wajib 3 periode\n";
        $context .= "- CONTOH PERBANDINGAN: 'Hari ini Rp 500 ribu, kemarin Rp 2 juta (turun Rp 1,5 juta)' BUKAN 'turun 75%'\n\n";

        // === STEP 3: Try Gemini API first ===
        try {
            $apiKey = env('GEMINI_API_KEY');
            
            \Log::info('Chatbot Request', [
                'user_message' => $userMessage,
                'today_total' => $today_total_donasi,
                'yesterday_total' => $yesterday_total_donasi
            ]);
            
            $response = Http::timeout(30)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $context . "USER: " . $userMessage]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.4,
                        'topK' => 20,
                        'topP' => 0.8,
                        'maxOutputTokens' => 500,
                    ],
                    'safetySettings' => [
                        [
                            'category' => 'HARM_CATEGORY_HARASSMENT',
                            'threshold' => 'BLOCK_NONE'
                        ],
                        [
                            'category' => 'HARM_CATEGORY_HATE_SPEECH',
                            'threshold' => 'BLOCK_NONE'
                        ],
                        [
                            'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                            'threshold' => 'BLOCK_NONE'
                        ],
                        [
                            'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                            'threshold' => 'BLOCK_NONE'
                        ]
                    ]
                ]
            );

            \Log::info('Gemini API response status:', ['status' => $response->status()]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $aiResponse = $data['candidates'][0]['content']['parts'][0]['text'];
                    
                    // === POST-PROCESSING: Filter kata-kata terlarang ===
                    $forbidden_patterns = [
                        '/target/i',
                        '/pencapaian target/i',
                        '/mencapai \d+%/i',
                        '/\d+%/',  // Any percentage
                        '/naik \d+%/i',
                        '/turun \d+%/i',
                        '/meningkat \d+%/i',
                        '/menurun \d+%/i',
                    ];
                    
                    $has_forbidden = false;
                    foreach ($forbidden_patterns as $pattern) {
                        if (preg_match($pattern, $aiResponse)) {
                            $has_forbidden = true;
                            \Log::warning('AI response contains forbidden pattern', [
                                'pattern' => $pattern,
                                'response' => substr($aiResponse, 0, 200)
                            ]);
                            break;
                        }
                    }
                    
                    // Jika ada kata terlarang, regenerate HANYA 1 KALI
                    if ($has_forbidden) {
                        \Log::info('Regenerating response due to forbidden content (ATTEMPT 1/1)...');
                        
                        $strictContext = "⚠️⚠️⚠️ EMERGENCY OVERRIDE - ABSOLUTE RULES ⚠️⚠️⚠️\n";
                        $strictContext .= "YOU ARE STRICTLY FORBIDDEN TO USE:\n";
                        $strictContext .= "- The word 'target' or 'pencapaian target'\n";
                        $strictContext .= "- ANY percentage symbol (%) or percentage numbers (like 101%, 85%, 20%)\n";
                        $strictContext .= "- Phrases like 'naik 20%', 'turun 15%', 'mencapai 101%'\n\n";
                        $strictContext .= "YOU MUST ONLY USE:\n";
                        $strictContext .= "- Nominal amounts: 'Rp 500 ribu', 'Rp 2 juta'\n";
                        $strictContext .= "- Nominal differences: 'naik Rp 600 ribu', 'turun Rp 1,5 juta'\n";
                        $strictContext .= "- Example: 'Hari ini Rp 500 ribu, kemarin Rp 2 juta, turun Rp 1,5 juta'\n\n";
                        $strictContext .= $context . "USER: " . $userMessage;
                        
                        $retryResponse = Http::timeout(30)->post(
                            "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
                            [
                                'contents' => [
                                    [
                                        'parts' => [
                                            ['text' => $strictContext]
                                        ]
                                    ]
                                ],
                                'generationConfig' => [
                                    'temperature' => 0.3,  // Even lower
                                    'topK' => 10,
                                    'topP' => 0.7,
                                    'maxOutputTokens' => 500,
                                ],
                                'safetySettings' => [
                                    [
                                        'category' => 'HARM_CATEGORY_HARASSMENT',
                                        'threshold' => 'BLOCK_NONE'
                                    ],
                                    [
                                        'category' => 'HARM_CATEGORY_HATE_SPEECH',
                                        'threshold' => 'BLOCK_NONE'
                                    ],
                                    [
                                        'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                                        'threshold' => 'BLOCK_NONE'
                                    ],
                                    [
                                        'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                                        'threshold' => 'BLOCK_NONE'
                                    ]
                                ]
                            ]
                        );
                        
                        if ($retryResponse->successful()) {
                            $retryData = $retryResponse->json();
                            if (isset($retryData['candidates'][0]['content']['parts'][0]['text'])) {
                                $retryAiResponse = $retryData['candidates'][0]['content']['parts'][0]['text'];
                                
                                // Cek lagi apakah retry masih pakai kata terlarang
                                $retryStillForbidden = false;
                                foreach ($forbidden_patterns as $pattern) {
                                    if (preg_match($pattern, $retryAiResponse)) {
                                        $retryStillForbidden = true;
                                        break;
                                    }
                                }
                                
                                if ($retryStillForbidden) {
                                    \Log::warning('Retry still contains forbidden content, using fallback', [
                                        'retry_response' => substr($retryAiResponse, 0, 200)
                                    ]);
                                    // Langsung pakai fallback, jangan retry lagi!
                                    return $this->getFallbackResponse($userMessage, $today_total_donasi, $today_jumlah_donatur, $today_jumlah_csAktif, $today_jumlah_transaksi, $today_avg_donasi, $today_topCS);
                                } else {
                                    $aiResponse = $retryAiResponse;
                                    \Log::info('Retry successful, forbidden content removed');
                                }
                            }
                        } else {
                            \Log::warning('Retry failed, using original response');
                            // Pakai response original atau fallback
                        }
                    }
                    
                    \Log::info('Gemini API success');
                    
                    // Save bot response to conversation history
                    $conversationHistory[] = [
                        'role' => 'bot',
                        'message' => $aiResponse,
                        'timestamp' => now()->toDateTimeString()
                    ];
                    
                    // Store conversation history in session (expires in 30 minutes)
                    session()->put("chatbot.{$sessionId}.history", $conversationHistory);
                    session()->put("chatbot.{$sessionId}.last_activity", now()->timestamp);
                    
                    return response()->json([
                        'success' => true,
                        'response' => $aiResponse,
                        'source' => 'gemini',
                        'session_id' => $sessionId,
                        'data' => [
                            'today' => [
                                'total_donasi' => $today_total_donasi,
                                'jumlah_donatur' => $today_jumlah_donatur,
                                'cs_aktif' => $today_jumlah_csAktif,
                                'transaksi' => $today_jumlah_transaksi,
                                'avg_donasi' => $today_avg_donasi,
                                'top_cs' => $today_topCS,
                                'tim' => [
                                    'cabang' => $today_cabang_total,
                                    'pusat' => $today_pusat_total
                                ],
                                'program' => [
                                    'sedekah_subuh' => $today_sedekah_subuh,
                                    'sedekah_jumat' => $today_sedekah_jumat,
                                    'infaq_makan' => $today_infaq_makan
                                ],
                                'kategori' => [
                                    'cross_selling' => $today_cross_selling,
                                    'infaq' => $today_infaq_total,
                                    'wakaf' => $today_wakaf_total,
                                    'produk' => $today_produk_total,
                                    'zakat' => $today_zakat_total,
                                    'platform' => $today_platform_total
                                ],
                                'top_items' => [
                                    'cross_selling' => $today_top_cross_selling,
                                    'produk' => $today_top_produk,
                                    'zakat' => $today_top_zakat
                                ],
                                'friday' => [
                                    'total' => $today_friday_total,
                                    'donatur' => $today_friday_donatur
                                ]
                            ],
                            'week' => [
                                'total_donasi' => $week_total_donasi,
                                'jumlah_donatur' => $week_jumlah_donatur,
                                'cs_aktif' => $week_jumlah_csAktif,
                                'transaksi' => $week_jumlah_transaksi,
                                'avg_donasi' => $week_avg_donasi,
                                'top_cs' => $week_topCS,
                                'tim' => [
                                    'cabang' => $week_cabang_total,
                                    'pusat' => $week_pusat_total
                                ],
                                'program' => [
                                    'sedekah_subuh' => $week_sedekah_subuh,
                                    'sedekah_jumat' => $week_sedekah_jumat,
                                    'infaq_makan' => $week_infaq_makan
                                ],
                                'kategori' => [
                                    'cross_selling' => $week_cross_selling,
                                    'infaq' => $week_infaq_total,
                                    'wakaf' => $week_wakaf_total,
                                    'produk' => $week_produk_total,
                                    'zakat' => $week_zakat_total,
                                    'platform' => $week_platform_total
                                ],
                                'top_items' => [
                                    'cross_selling' => $week_top_cross_selling,
                                    'produk' => $week_top_produk,
                                    'zakat' => $week_top_zakat
                                ],
                                'friday' => [
                                    'total' => $week_friday_total,
                                    'donatur' => $week_friday_donatur
                                ]
                            ],
                            'month' => [
                                'total_donasi' => $month_total_donasi,
                                'jumlah_donatur' => $month_jumlah_donatur,
                                'cs_aktif' => $month_jumlah_csAktif,
                                'transaksi' => $month_jumlah_transaksi,
                                'avg_donasi' => $month_avg_donasi,
                                'top_cs' => $month_topCS,
                                'tim' => [
                                    'cabang' => $month_cabang_total,
                                    'pusat' => $month_pusat_total
                                ],
                                'program' => [
                                    'sedekah_subuh' => $month_sedekah_subuh,
                                    'sedekah_jumat' => $month_sedekah_jumat,
                                    'infaq_makan' => $month_infaq_makan
                                ],
                                'kategori' => [
                                    'cross_selling' => $month_cross_selling,
                                    'infaq' => $month_infaq_total,
                                    'wakaf' => $month_wakaf_total,
                                    'produk' => $month_produk_total,
                                    'zakat' => $month_zakat_total,
                                    'platform' => $month_platform_total
                                ],
                                'top_items' => [
                                    'cross_selling' => $month_top_cross_selling,
                                    'produk' => $month_top_produk,
                                    'zakat' => $month_top_zakat
                                ],
                                'friday' => [
                                    'total' => $month_friday_total,
                                    'donatur' => $month_friday_donatur
                                ]
                            ]
                        ]
                    ]);
                }
            }

            // === STEP 4: Fallback to rule-based if API fails ===
            $responseData = $response->json();
            $statusCode = $response->status();
            
            \Log::warning('Gemini API failed, using fallback', [
                'status' => $statusCode,
                'error' => $responseData['error']['message'] ?? 'Unknown error'
            ]);
            
            return $this->getFallbackResponse($userMessage, $today_total_donasi, $today_jumlah_donatur, $today_jumlah_csAktif, $today_jumlah_transaksi, $today_avg_donasi, $today_topCS);

        } catch (\Exception $e) {
            \Log::error('Gemini API exception:', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => basename($e->getFile())
            ]);
            
            // Fallback to rule-based on exception
            return $this->getFallbackResponse($userMessage, $today_total_donasi, $today_jumlah_donatur, $today_jumlah_csAktif, $today_jumlah_transaksi, $today_avg_donasi, $today_topCS);
        }
    }

    private function getFallbackResponse($message, $total_donasi, $jumlah_donatur, $jumlah_csAktif, $jumlah_donasi, $avg_donasi, $topCS)
    {
        $msg = strtolower($message);
        $response = '';

        \Log::info('Using fallback response', ['message_keyword' => substr($msg, 0, 50)]);

        // Total donasi
        if (str_contains($msg, 'donasi') && (str_contains($msg, 'total') || str_contains($msg, 'hari ini') || str_contains($msg, 'berapa'))) {
            $response = "Total donasi hari ini adalah **Rp " . number_format($total_donasi, 0, ',', '.') . "**. 📊\n\n";
            $response .= "**Detail:**\n";
            $response .= "• Jumlah donatur: {$jumlah_donatur} orang\n";
            $response .= "• Total transaksi: {$jumlah_donasi} donasi\n";
            $response .= "• Rata-rata per donatur: Rp " . number_format($avg_donasi, 0, ',', '.') . "\n\n";
            $response .= "Alhamdulillah, terima kasih atas dukungan para donatur! 🙏";
        }
        // CS Aktif
        elseif (str_contains($msg, 'cs') || str_contains($msg, 'customer service')) {
            $response = "Saat ini ada **{$jumlah_csAktif} Customer Service aktif** yang bertugas. 👥\n\n";
            
            if ($topCS && $topCS->isNotEmpty()) {
                $response .= "**Top 3 CS Hari Ini:**\n";
                foreach ($topCS as $index => $cs) {
                    $medal = ['🥇', '🥈', '🥉'][$index] ?? '🏅';
                    $response .= "{$medal} {$cs->nama_cs} - Rp " . number_format($cs->total_perolehan, 0, ',', '.') . " ({$cs->jumlah_donatur} donatur)\n";
                }
            }
            $response .= "\nSemangat untuk tim CS kita! 💪";
        }
        // Performa/Statistik/Trend
        elseif (str_contains($msg, 'performa') || str_contains($msg, 'statistik') || str_contains($msg, 'trend') || str_contains($msg, 'analisis')) {
            $response = "📈 **Ringkasan Performa Hari Ini:**\n\n";
            $response .= "💰 Total Donasi: Rp " . number_format($total_donasi, 0, ',', '.') . "\n";
            $response .= "👥 Jumlah Donatur: {$jumlah_donatur} orang\n";
            $response .= "🎯 CS Aktif: {$jumlah_csAktif} tim\n";
            $response .= "📦 Total Transaksi: {$jumlah_donasi} donasi\n";
            $response .= "📊 Rata-rata/Donatur: Rp " . number_format($avg_donasi, 0, ',', '.') . "\n\n";
            
            // Only fetch if needed
            if (!$topCS || (is_object($topCS) && method_exists($topCS, 'isEmpty') && $topCS->isEmpty())) {
                $topCS = DB::table('laporans')
                    ->select('nama_cs', DB::raw('SUM(jml_perolehan) as total_perolehan'))
                    ->whereDate('tanggal', Carbon::today())
                    ->groupBy('nama_cs')
                    ->orderByDesc('total_perolehan')
                    ->limit(1)
                    ->first();
            }
            
            // Safe check for top CS
            $top1 = null;
            if ($topCS) {
                if (is_object($topCS) && !method_exists($topCS, 'isEmpty')) {
                    // Single object from ->first()
                    $top1 = $topCS;
                } elseif (is_object($topCS) && method_exists($topCS, 'isNotEmpty') && $topCS->isNotEmpty()) {
                    // Collection
                    $top1 = $topCS->first();
                }
            }
            
            if ($top1 && isset($top1->nama_cs)) {
                $response .= "**Performer Terbaik:**\n";
                $response .= "🏆 {$top1->nama_cs} dengan Rp " . number_format($top1->total_perolehan, 0, ',', '.') . "\n\n";
            }
            $response .= "Keep up the great work! 🚀";
        }
        // Top CS
        elseif (str_contains($msg, 'top') || str_contains($msg, 'terbaik') || str_contains($msg, 'tertinggi')) {
            if ($topCS && $topCS->isNotEmpty()) {
                $response = "🏆 **Top 3 CS Hari Ini:**\n\n";
                foreach ($topCS as $index => $cs) {
                    $medal = ['🥇', '🥈', '🥉'][$index] ?? '🏅';
                    $response .= "{$medal} **{$cs->nama_cs}**\n";
                    $response .= "   • Perolehan: Rp " . number_format($cs->total_perolehan, 0, ',', '.') . "\n";
                    $response .= "   • Donatur: {$cs->jumlah_donatur} orang\n\n";
                }
                $response .= "Luar biasa! 👏";
            } else {
                $response = "Belum ada data CS hari ini. Semangat memulai hari! 💪";
            }
        }
        // Bantuan
        elseif (str_contains($msg, 'bantuan') || str_contains($msg, 'help') || str_contains($msg, 'bisa apa')) {
            $response = "Halo! Saya **Sakhi AI**, asisten cerdas AB Barat. 🤖\n\n";
            $response .= "**Saya bisa membantu Anda dengan:**\n";
            $response .= "✅ Informasi total donasi hari ini\n";
            $response .= "✅ Jumlah CS aktif dan performanya\n";
            $response .= "✅ Statistik & analisis performa\n";
            $response .= "✅ Top CS hari ini\n";
            $response .= "✅ Data donatur\n\n";
            $response .= "Silakan tanya apa saja! 😊";
        }
        // Greeting
        elseif (str_contains($msg, 'halo') || str_contains($msg, 'hi') || str_contains($msg, 'hai') || str_contains($msg, 'hello') || str_contains($msg, 'assalamualaikum')) {
            $response = "Ahlan wa sahlan! Ada yang bisa saya bantu? 😊";
        }
        // Thank you
        elseif (str_contains($msg, 'terima kasih') || str_contains($msg, 'thanks') || str_contains($msg, 'makasih')) {
            $response = "Sama-sama! Barakallah fiik. Silakan tanya kapan saja ya 🙏";
        }
        // Default response
        else {
            $response = "Maaf, saya belum mengerti pertanyaan Anda. 🤔\n\n";
            $response .= "**Coba tanyakan tentang:**\n";
            $response .= "• Total donasi hari ini\n";
            $response .= "• Jumlah CS aktif\n";
            $response .= "• Performa dan statistik\n";
            $response .= "• Top CS hari ini\n\n";
            $response .= "Atau ketik \"bantuan\" untuk info lebih lanjut.";
        }

        return response()->json([
            'success' => true,
            'response' => $response,
            'source' => 'fallback',
            'data' => [
                'total_donasi' => $total_donasi,
                'jumlah_donatur' => $jumlah_donatur,
                'jumlah_csAktif' => $jumlah_csAktif,
                'jumlah_donasi' => $jumlah_donasi
            ]
        ]);
    }
    
    /**
     * Clear conversation history for a session
     */
    public function clearHistory(Request $request)
    {
        $sessionId = $request->input('session_id');
        
        if ($sessionId) {
            session()->forget("chatbot.{$sessionId}");
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Conversation history cleared'
        ]);
    }
    
    /**
     * Get conversation history for a session
     */
    public function getHistory(Request $request)
    {
        $sessionId = $request->input('session_id');
        
        if (empty($sessionId)) {
            return response()->json([
                'success' => false,
                'error' => 'Session ID required'
            ], 400);
        }
        
        $history = session()->get("chatbot.{$sessionId}.history", []);
        $lastActivity = session()->get("chatbot.{$sessionId}.last_activity");
        
        // Check if session expired (30 minutes)
        if ($lastActivity && (now()->timestamp - $lastActivity) > 1800) {
            session()->forget("chatbot.{$sessionId}");
            return response()->json([
                'success' => true,
                'expired' => true,
                'history' => []
            ]);
        }
        
        return response()->json([
            'success' => true,
            'history' => $history,
            'last_activity' => $lastActivity
        ]);
    }
}
