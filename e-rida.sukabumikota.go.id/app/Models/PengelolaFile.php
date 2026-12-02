<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengelolaFile extends Model
{
    use HasFactory;
    protected $table = 'pengelola_files'; // Nama tabel yang baru

    protected $fillable = [
        'judul',
        'tahun',
        'file_path',
    ];
}