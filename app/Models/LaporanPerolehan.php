<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanPerolehan extends Model
{
    use HasFactory;

    protected $table = 'laporans'; // Tabel yang digunakan

    // Field yang bisa diisi (fillable)
    protected $fillable = [
        'id',
        'tanggal',
        'tim',
        'nama_cs',
        'perolehan_jam',
        'jml_database',
        'jml_perolehan',
        'nama_bank',
        'no_rek',
        'did',
        'nama_donatur',
        'kode_negara',
        'no_hp',
        'followup_wa',
        'hasil_dari',
        'prg_cross_selling',
        'adsense',
        'e_commerce',
        'nama_produk',
        'zakat',
        'nama_platform',
        'kat_donatur',
        'jenis_kelamin',
        'email',
        'sosmed_account',
        'alamat',
        'program',
        'channel',
        'fundraiser',
        'keterangan',
    ];
}
