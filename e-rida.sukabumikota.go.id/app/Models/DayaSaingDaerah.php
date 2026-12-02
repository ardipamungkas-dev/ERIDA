<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DayaSaingDaerah extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'daya_saing_daerah';

    protected $fillable = [
        'tahun',
        'judul',
        'file',
    ];
}