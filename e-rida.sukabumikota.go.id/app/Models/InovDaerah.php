<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InovDaerah extends Model
{
    use HasFactory;

    protected $table = 'inovasi_daerahs';

    protected $fillable = [
        'nama_pemda',
        'nama_inovasi',
        'nama_akun',
        'koordinat',
        'tahapan_inovasi',
        'inisiator_inovasi',
        'nama_inisiator',
        'jenis_inovasi',
        'klasifikasi_inovasi',
        'bentuk_inovasi',
        'asta_cita',
        'klaster_pkpn',
        'sub_klaster_pkpn',
        'urusan_pemerintahan_utama',
        'jenis_urusan',
        'waktu_uji_coba',
        'waktu_penerapan',
        'is_perkembangan',
        'rancang_bangun',
        'tujuan_inovasi',
        'manfaat_diperoleh',
        'hasil_inovasi',
        'file_anggaran',
        'file_profil_bisnis',
        'file_haki',
        'file_penghargaan',
        'is_penghargaan',
        'status',
    ];

    protected $casts = [
        'waktu_uji_coba' => 'date',
        'waktu_penerapan' => 'date',
        'is_perkembangan' => 'boolean',
        'is_penghargaan' => 'boolean',
    ];

    public function indikators()
    {
        return $this->hasMany(InovasiIndikator::class, 'inovasi_id');
    }
}
