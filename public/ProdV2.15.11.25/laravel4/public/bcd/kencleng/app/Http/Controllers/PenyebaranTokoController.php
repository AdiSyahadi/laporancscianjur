<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenyebaranToko;

class PenyebaranTokoController extends Controller
{
    public function create()
    {
        return view('penyebaran');
    }

    public function store(Request $request)
{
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
    ]);

    PenyebaranToko::create($validated);

    return redirect()->back()->with('success', 'Data berhasil disimpan!');
}

}
