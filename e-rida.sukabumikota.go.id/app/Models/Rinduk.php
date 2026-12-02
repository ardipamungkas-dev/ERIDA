<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rinduk extends Model
{
    use HasFactory;

    protected $table = 'rinduks';
    protected $fillable = [
        'judul',
        'gambar',
        'file',
        'status',
    ];
}