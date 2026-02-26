<?php

namespace App\Http\Controllers;

use App\Models\CsBlock;
use App\Models\CustomerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CsBlockController extends Controller
{
    /**
     * Tampilkan form blokir CS
     */
    public function index()
    {
        // Ambil daftar nama CS dari tabel customer_services (sama dengan form CRM)
        $csList = CustomerService::orderBy('name')->pluck('name');
        return view('blokir-cs', compact('csList'));
    }

    /**
     * Simpan data CS yang diblokir
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_cs' => 'required|string',
            'tanggal_blokir' => 'required|date',
            'jam_blokir' => 'required',
            'alasan_blokir' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        CsBlock::create([
            'nama_cs' => $request->nama_cs,
            'tanggal_blokir' => $request->tanggal_blokir,
            'jam_blokir' => $request->jam_blokir,
            'alasan_blokir' => $request->alasan_blokir,
            'catatan' => $request->catatan,
            'created_by' => Auth::user()->name ?? 'System',
            'status' => 'Diblokir',
        ]);

        return redirect()->route('status-cs')->with('success', 'CS berhasil diblokir!');
    }

    /**
     * Tampilkan dashboard status CS yang diblokir
     */
    public function statusIndex(Request $request)
    {
        $query = CsBlock::query()->orderBy('created_at', 'desc');

        // Filter by date range
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_blokir', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_blokir', '<=', $request->tanggal_sampai);
        }

        // Filter by CS name
        if ($request->filled('nama_cs')) {
            $query->where('nama_cs', $request->nama_cs);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $csBlocks = $query->get();
        $csList = CustomerService::orderBy('name')->pluck('name');

        return view('status-cs', compact('csBlocks', 'csList'));
    }

    /**
     * Update status CS block (mark as completed)
     */
    public function update(Request $request, $id)
    {
        $csBlock = CsBlock::findOrFail($id);
        $csBlock->update([
            'status' => 'Selesai',
            'catatan' => $request->catatan ?? $csBlock->catatan,
        ]);

        return redirect()->route('status-cs')->with('success', 'Status CS berhasil diupdate!');
    }

    /**
     * Delete CS block record
     */
    public function destroy($id)
    {
        $csBlock = CsBlock::findOrFail($id);
        $csBlock->delete();

        return redirect()->route('status-cs')->with('success', 'Data CS berhasil dihapus!');
    }
}
