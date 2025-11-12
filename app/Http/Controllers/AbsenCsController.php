<?php

namespace App\Http\Controllers;

use App\Models\AbsenCs;
use App\Models\CustomerService;
use App\Models\DataPegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AbsenCsController extends Controller
{
    public function create()
    {
        // Ambil nama CS dari tabel customer_services
        $nama_cs = DataPegawai::pluck('nama_pegawai'); // Sesuaikan jika field bukan 'name'
        return view('absen.create', compact('nama_cs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_cs' => 'required|string|max:255',
            'status_kehadiran' => 'required',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'tipe_absen' => 'required',
            'foto_base64' => 'required',
            'lokasi' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        // Simpan foto dari base64
        $image = $request->input('foto_base64');
        $image = str_replace('data:image/jpeg;base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        $imageName = 'absen_' . Str::random(10) . '.jpg';
        Storage::disk('public')->put("absen_foto/{$imageName}", base64_decode($image));

        // Simpan data ke database
        AbsenCs::create([
            'nama_cs' => $request->nama_cs,
            'status_kehadiran' => $request->status_kehadiran,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'tipe_absen' => $request->tipe_absen,
            'foto' => "absen_foto/{$imageName}",
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('absen.create')->with('success', 'Absen berhasil disimpan');
    }
}
