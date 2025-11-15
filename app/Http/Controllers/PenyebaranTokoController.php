<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenyebaranToko;
use App\Models\CustomerService;
use Illuminate\Support\Facades\Storage;

class PenyebaranTokoController extends Controller
{
    public function create()
    {
        // Ambil nama CS dan tim dari model CustomerService
        $nama_cs = CustomerService::orderBy('name')->pluck('name');
        $teams = CustomerService::distinct('team')->orderBy('team')->pluck('team');
        return view('penyebaran', compact('nama_cs', 'teams'));
    }

    public function store(Request $request)
    {
        // Validasi data form
        $validated = $request->validate([
            'tanggal_registrasi' => 'required|date',
            'nama_cs' => 'required|string',
            'nomor_kencleng' => 'required|string',
            'nama_toko' => 'required|string',
            'nama_donatur' => 'required|string',
            'no_hp' => 'required|string',
            'alamat' => 'required|string',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'status' => 'nullable|string',
            'foto_base64' => 'nullable|string'
        ]);

        // Tangani foto jika ada
        if (!empty($validated['foto_base64'])) {
            $imageData = $validated['foto_base64'];

            // Bersihkan header base64 (misal: data:image/png;base64,)
            $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
            $imageData = str_replace(' ', '+', $imageData);

            // Buat nama file unik
            $filename = 'penyebarantoko_' . time() . '.png';

            // Simpan ke storage/app/public/penyebarantoko
            Storage::disk('public')->put("penyebarantoko/{$filename}", base64_decode($imageData));

            // Simpan path file ke kolom foto_base64
            $validated['foto_base64'] = "penyebarantoko/{$filename}";
        }

        // Simpan ke database
        PenyebaranToko::create($validated);

        return redirect()->back()->with('success', 'Data berhasil disimpan!');
    }
}
