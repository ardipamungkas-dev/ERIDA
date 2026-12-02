<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inovasi extends Model
{
    use HasFactory;

    protected $table = 'inovasis';
    
    protected $fillable = [
        'nama_inovasi',
        'tahapan_inovasi',
        'urusan_pemerintahan',
        'perangkat_daerah',
        'waktu_uji_coba',
        'waktu_penerapan',
        'skor_kematangan',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'waktu_uji_coba' => 'date',
        'waktu_penerapan' => 'date',
    ];
}