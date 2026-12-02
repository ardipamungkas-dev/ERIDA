<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Nama Model baru: InovasiDaerahData
class InovasiDaerah extends Model
{
   use HasFactory;

    protected $fillable = [
        'judul',
        'tahun',
        'file_path',
    ];
}