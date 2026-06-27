<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';

    protected $fillable = [
        'id_penyewaan',
        'tanggal_kembali',
        'hari_terlambat',
        'denda',
        'denda_kerusakan',
        'total_denda',
        'status_denda',
        'kondisi_alat',
        'jam_penggunaan',
        'hasil_inspeksi',
        'catatan_kerusakan',
        'foto_kerusakan',
        'perlu_servis',
    ];

    public function penyewaan()
    {
        return $this->belongsTo(Penyewaan::class, 'id_penyewaan', 'id_penyewaan');
    }
}
