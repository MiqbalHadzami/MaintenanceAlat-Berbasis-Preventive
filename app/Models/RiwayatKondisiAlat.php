<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatKondisiAlat extends Model
{
    use HasFactory;

    protected $table = 'riwayat_kondisi_alat';
    protected $primaryKey = 'id_riwayat';

    protected $fillable = [
        'id_alat',
        'kondisi_sebelumnya',
        'kondisi_sekarang',
        'keterangan',
        'tanggal',
    ];

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'id_alat', 'id_alat');
    }
}
