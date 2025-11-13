<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerService;
use App\Models\LaporanPerolehan;

class PartnershipController extends Controller
{
    public function create()
    {
        $nama_cs = CustomerService::pluck('name');
        
        // Data teams untuk dropdown
        $teams = [
            'Bersatu',
            'Berkah',
            'Berjaya',
            'Berdaya',
            'Berlian',
            'Bening',
            'Berani'
        ];
        
        return view('partnership', compact('nama_cs', 'teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_cs' => 'required|string|max:255',
            'tim' => 'required|string|max:255',
            'hasil_dari' => 'nullable|string|max:255',
            'nama_donatur' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'nama_bank' => 'nullable|string|max:100',
            'no_rek' => 'nullable|string|max:50',
            'jml_perolehan' => 'nullable|integer',
            'keterangan' => 'nullable|string',
        ]);

        // Set hasil_dari as Partnership if not specified
        if (empty($validated['hasil_dari'])) {
            $validated['hasil_dari'] = 'Partnership';
        }

        LaporanPerolehan::create($validated);

        return redirect()->route('partnership.create')->with('success', 'Data partnership berhasil disimpan.');
    }
}
