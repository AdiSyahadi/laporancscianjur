<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanPerolehan extends Model
{
    use HasFactory;

    protected $table = 'laporans'; // Tabel yang digunakan

    // Field yang bisa diisi (fillable) — disesuaikan dengan struktur tabel DB
    protected $fillable = [
        'tanggal',
        'tim',
        'nama_cs',
        'perolehan_jam',
        'jml_database',
        'jml_perolehan',
        'rekening_tujuan',
        'did',
        'nama_donatur',
        'kode_negara',
        'no_hp',
        'followup_wa',
        'hasil_dari',
        'prg_cross_selling',
        'adsense',
        'e_commerce',
        'program_utama',
        'nama_produk',
        'zakat',
        'wakaf',
        'nama_platform',
        'jenis_konten',
        'kat_donatur',
        'jenis_kelamin',
        'email',
        'sosmed_account',
        'alamat',
        'program',
        'channel',
        'fundraiser',
        'keterangan',
        'nama_bank',
        'no_rek',
        'sudah_dihubungi',
    ];
}
