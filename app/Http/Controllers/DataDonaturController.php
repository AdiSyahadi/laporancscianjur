<?php

namespace App\Http\Controllers;
use App\Models\DaftarDonatur;
use Illuminate\Http\Request;

class DataDonaturController extends Controller
{
    public function lookup(Request $request)
    {
        $donatur = DaftarDonatur::where('no_hp', $request->no_hp)->first();

        if ($donatur) {
            return response()->json([
                'kat_donatur' => $donatur->kat_donatur,
                'did' => $donatur->did,
                'nama_donatur' => $donatur->nama_donatur,
                'jenis_kelamin' => $donatur->jenis_kelamin,
            ]);
        }

        return response()->json([], 404);
    }
}
