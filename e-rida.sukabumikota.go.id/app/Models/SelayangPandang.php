<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SelayangPandang extends Model
{
    use HasFactory;

    protected $table = 'selayang_pandangs';
    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'status',
    ];
}