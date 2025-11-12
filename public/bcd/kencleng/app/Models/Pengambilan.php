<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengambilan extends Model
{
    protected $table = 'laporans';
    protected $fillable = [
        'tanggal',
        'nama_cs',
        'tim',
        'nama_toko',
        'nama_donatur',
        'did',
        'jml_perolehan',
        'no_hp',
    ];
}
