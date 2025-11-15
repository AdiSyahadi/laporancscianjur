<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengambilan;
use App\Models\CustomerService;

class PengambilanController extends Controller
{
    public function create()
    {
        // Ambil nama CS dan tim dari model CustomerService
        $nama_cs = CustomerService::orderBy('name')->pluck('name');
        $teams = CustomerService::distinct('team')->orderBy('team')->pluck('team');
        return view('pengambilan', compact('nama_cs', 'teams'));
    }

    public function store(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'nama_cs' => 'required|string',
        'tim' => 'required|string',
        'nama_toko' => 'required|string',
        'nama_donatur' => 'required|string',
        'did' => 'required|string',
        'jml_perolehan' => 'required|numeric',
        'no_hp' => 'nullable|string', // jika no_hp tetap dikomentar di HTML
    ]);

    Pengambilan::create([
        'tanggal' => $request->tanggal,
        'nama_cs' => $request->nama_cs,
        'tim' => $request->tim,
        'nama_toko' => $request->nama_toko,
        'nama_donatur' => $request->nama_donatur,
        'did' => $request->did,
        'jml_perolehan' => $request->jml_perolehan,
        'no_hp' => $request->no_hp,
    ]);

    return redirect()->route('pengambilan.form')->with('success', 'Data berhasil disimpan!');
}


    
}
