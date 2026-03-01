<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\CustomerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    /**
     * Tampilkan form absensi dengan daftar nama CS dari DB
     */
    public function create()
    {
        // Ambil nama customer service dari tabel customer_services
        $csList = CustomerService::orderBy('name')->pluck('name');
        return view('absensi.form', compact('csList'));
    }

    /**
     * Simpan data absensi ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'status' => 'required|string',
            'ubudiyah' => 'required|string',
            'keterangan' => 'nullable|string',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'alamat' => 'nullable|string',
        ]);

        $absensi = Absensi::create([
            'nama' => $request->nama,
            'status' => $request->status,
            'ubudiyah' => $request->ubudiyah,
            'keterangan' => $request->keterangan,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'alamat' => $request->alamat,
            'jam' => now()->format('H:i:s'),
            'tanggal' => now()->format('Y-m-d'),
        ]);

        return redirect()->route('absensi.foto', $absensi->id);
    }

    /**
     * Tampilkan halaman upload foto setelah isi form
     */
    public function foto($id)
    {
        $absensi = Absensi::findOrFail($id);
        return view('absensi.foto', compact('absensi'));
    }

    /**
     * Simpan foto absensi (dalam bentuk base64) ke storage
     */
    public function submitFoto(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);
        $imageData = $request->image;

        if (!$imageData) {
            return redirect()->back()->with('error', 'Gambar tidak ditemukan.');
        }

        // Simpan gambar dari base64
        $image = str_replace('data:image/png;base64,', '', $imageData);
        $image = str_replace(' ', '+', $image);
        $filename = 'absensi_' . time() . '.png';

        Storage::disk('public')->put("foto/{$filename}", base64_decode($image));

        $absensi->update([
            'foto' => "foto/{$filename}",
        ]);

        return redirect()->route('absensi.create')->with('success', 'Absensi berhasil disimpan!');
    }
}
