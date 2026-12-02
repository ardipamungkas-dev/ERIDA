<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Definisi extends Model
{
    use HasFactory;

    protected $table = 'definisis';
    protected $fillable = [
        'judul',
        'deskripsi',
        'status',
    ];
}