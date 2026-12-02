<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilPenelitian extends Model
{
    use HasFactory;

    protected $table = 'hasil_penelitians';
    
    protected $fillable = [
    'id_ruang_lingkup', 
    'judul', 
    'tahun', 
    'pelaksana', 
    'abstrak', 
    'tindak_lanjut', 
    'file_dokumen', 
    'status'
];

    public function ruangLingkup()
{
    // Sesuaikan 'id_ruang_lingkup' (foreign key) dan 'No' (primary key di tabel tujuan)
    return $this->belongsTo(DataRuanglingkup::class, 'id_ruang_lingkup', 'No');
}
}

