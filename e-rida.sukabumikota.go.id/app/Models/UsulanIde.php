<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsulanIde extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'usulan_ides';

    // Kolom yang diizinkan untuk diisi secara massal
    protected $fillable = [
        'judul',
        'identifikasi_masalah',
        'tujuan_penelitian',
        'instansi',
        'nama',
        'email',
        'no_handphone',
        'image',
        'tor',
        'status'
    ];

    public function scopePending($query)
    {
        return $query->where('status', 'Diajukan');
    }
}
