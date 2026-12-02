<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InovasiIndikator extends Model
{
    use HasFactory;

    protected $table = 'inovasi_indikators';

    protected $fillable = [
        'inovasi_id',
        'no_indikator',
        'informasi_terpilih',
        'bobot',
        'file_path',
    ];

    /**
     * Relasi ke Model InovasiDaerah (Many to One)
     */
    public function inovasi()
    {
        return $this->belongsTo(InovasiDaerah::class, 'inovasi_id');
    }
}