<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    use HasFactory;

    protected $table = 'penyewaan';
    protected $primaryKey = 'id_penyewaan';

    protected $fillable = ['id_petani', 'tanggal_ambil', 'tanggal_jatuh_tempo', 'lama_sewa', 'total_biaya', 'status', 'foto_diri'];

    public function petani()
    {
        return $this->belongsTo(Petani::class, 'id_petani', 'id_petani');
    }

    public function detailPenyewaan()
    {
        return $this->hasMany(DetailPenyewaan::class, 'id_penyewaan', 'id_penyewaan');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_penyewaan', 'id_penyewaan');
    }

    public function pengiriman()
    {
        return $this->hasOne(Pengiriman::class, 'id_penyewaan', 'id_penyewaan');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_penyewaan', 'id_penyewaan');
    }
}
