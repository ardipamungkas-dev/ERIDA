<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StrukturOrganisasi extends Model
{
    use HasFactory;

    protected $table = 'struktur_organisasis';
    protected $fillable = [
        'nama',
        'jabatan',
        'deskripsi',
        'gambar',
        'social_fb',
        'social_ig',
        'social_linkedin',
        'status',
    ];
}