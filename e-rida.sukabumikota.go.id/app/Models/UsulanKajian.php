<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsulanKajian extends Model
{
    use HasFactory;

    protected $table = 'usulan_kajians';
    
    protected $fillable = [
      'judul_usulan',
    'identifikasi_masalah', // Harus sesuai dengan nama kolom di DB
    'tujuan_kajian',
    'instansi',
    'email',
    'phone',
    'file_tor',
    'status'
    ];
}