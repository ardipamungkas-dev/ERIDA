<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataIndeks extends Model
{
    use HasFactory;

    protected $table = 'data_indeks';
    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'status',
    ];
}