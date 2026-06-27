<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    use HasFactory;

    protected $table = 'alat';
    protected $primaryKey = 'id_alat';
    protected $appends = ['sisa_umur'];

    protected $fillable = [
        'id_kategori',
        'kode_alat',
        'nama_alat',
        'deskripsi',
        'harga_sewa',
        'stok',
        'kondisi',
        'gambar',
        'status',
        'jam_operasional',
        'threshold_jam',
        'skor_kesehatan',
        'status_kesehatan',
        'tanggal_servis_terakhir',
        'layak_disewa'
    ];

    public function kategoriAlat()
    {
        return $this->belongsTo(KategoriAlat::class, 'id_kategori', 'id_kategori');
    }

    public function detailPenyewaan()
    {
        return $this->hasMany(DetailPenyewaan::class, 'id_alat', 'id_alat');
    }

    public function perawatan()
    {
        return $this->hasMany(Perawatan::class, 'id_alat', 'id_alat');
    }

    public function monitoringAlat()
    {
        return $this->hasMany(MonitoringAlat::class, 'id_alat', 'id_alat');
    }

    public function riwayatKondisiAlat()
    {
        return $this->hasMany(RiwayatKondisiAlat::class, 'id_alat', 'id_alat');
    }

    public function prediksiPerawatan()
    {
        return $this->hasMany(PrediksiPerawatan::class, 'id_alat', 'id_alat');
    }

    public function getSisaUmurAttribute()
    {
        if ($this->threshold_jam <= 0) {
            return 100;
        }

        return max(0, 100 - round(($this->jam_operasional / $this->threshold_jam) * 100));
    }
}
