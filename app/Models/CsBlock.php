<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CsBlock extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_cs',
        'tanggal_blokir',
        'jam_blokir',
        'alasan_blokir',
        'status',
        'catatan',
        'created_by',
    ];

    protected $casts = [
        'tanggal_blokir' => 'date',
    ];
}
