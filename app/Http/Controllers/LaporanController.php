<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerService;
use App\Models\LaporanPerolehan;

class LaporanController extends Controller
{
    public function create()
    {
        // Ambil nama CS dan tim dari model CustomerService
        $nama_cs = CustomerService::orderBy('name')->pluck('name');
        $teams = CustomerService::distinct('team')->orderBy('team')->pluck('team');
        return view('crm', compact('nama_cs', 'teams'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
    'tanggal' => 'nullable|date',
    'tim' => 'nullable|string|max:255',
    'nama_cs' => 'nullable|string|max:255',
    'perolehan_jam' => 'nullable|string|max:255',
    'jml_database' => 'nullable|integer',
    'jml_perolehan' => 'nullable|integer',
    'nama_bank' => 'nullable|string|max:100',
    'no_rek' => 'nullable|string|max:50',
    'did' => 'nullable|string|max:255',
    'nama_donatur' => 'nullable|string|max:255',
    'nama_toko' => 'nullable|string|max:255',
    'kode_negara' => 'nullable|string|max:10',
    'no_hp' => 'nullable|string|max:20',
    'followup_wa' => 'nullable|string|max:255',
    'hasil_dari' => 'nullable|string|max:255',
    'prg_cross_selling' => 'nullable|string|max:255',
    'adsense' => 'nullable|string|max:255',
    'e_commerce' => 'nullable|string|max:255',
    'program_utama' => 'nullable|string|max:255',
    'nama_produk' => 'nullable|string|max:255',
    'zakat' => 'nullable|string|max:255',
    'wakaf' => 'nullable|string|max:255',
    'nama_platform' => 'nullable|string|max:255',
    'jenis_konten' => 'nullable|string|max:255',
    'kat_donatur' => 'nullable|string|max:255',
    'jenis_kelamin' => 'nullable|string|max:255',
    'email' => 'nullable|string|max:255',
    'sosmed_account' => 'nullable|string|max:255',
    'alamat' => 'nullable|string',
    'program' => 'nullable|string|max:255',
    'channel' => 'nullable|string|max:255',
    'fundraiser' => 'nullable|string|max:255',
    'keterangan' => 'nullable|string',
]);


    LaporanPerolehan::create($validated);

    return redirect()->route('laporans.create')->with('success', 'Laporan berhasil disimpan.');
}

}
