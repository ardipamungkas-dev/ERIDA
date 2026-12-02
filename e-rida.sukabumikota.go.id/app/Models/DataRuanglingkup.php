<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataRuanglingkup extends Model
{
    use HasFactory;

    protected $table = 'ruang_lingkups';

    // Sesuaikan primary key karena di database Anda namanya 'No'
    protected $primaryKey = 'No'; 

    // MATIKAN TIMESTAMPS (Penting agar error 'updated_at' hilang)
    public $timestamps = false;

    // Daftarkan kolom yang boleh diisi (mass assignment)
    protected $fillable = ['Nama_Ruang'];
}