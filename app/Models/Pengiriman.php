<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    use HasFactory;

    protected $table = 'pengiriman';
    protected $primaryKey = 'id_pengiriman';

    // TAMBAHAN: Kolom id_wilayah, metode_pengiriman, dan nama_kurir dimasukkan ke sini
    protected $fillable = [
        'id_penyewaan',
        'id_wilayah',
        'metode_pengiriman',
        'alamat_tujuan',
        'tanggal_kirim',
        'tanggal_kembali',
        'biaya_kirim',
        'status_pengiriman',
        'nama_kurir'
    ];

    // Relasi ke tabel Penyewaan (Sudah ada)
    public function penyewaan()
    {
        return $this->belongsTo(Penyewaan::class, 'id_penyewaan', 'id_penyewaan');
    }

    // TAMBAHAN: Relasi ke tabel Wilayah agar Admin/Pelanggan bisa tahu nama Kecamatannya
    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class, 'id_wilayah', 'id_wilayah');
    }
}
