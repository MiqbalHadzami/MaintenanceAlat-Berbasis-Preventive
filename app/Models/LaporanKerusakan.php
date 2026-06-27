<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKerusakan extends Model
{
    use HasFactory;

    protected $table      = 'laporan_kerusakan';
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_alat',
        'id_pengembalian',
        'judul_kerusakan',
        'deskripsi_kerusakan',
        'foto_kerusakan',
        'tingkat_kerusakan',
        'estimasi_biaya',
        'biaya_aktual',
        'status_perbaikan',
        'teknisi',
        'tanggal_mulai_perbaikan',
        'tanggal_selesai_perbaikan',
        'catatan_teknisi',
    ];

    protected $casts = [
        'tanggal_mulai_perbaikan'   => 'date',
        'tanggal_selesai_perbaikan' => 'date',
        'estimasi_biaya'            => 'decimal:2',
        'biaya_aktual'              => 'decimal:2',
    ];

    // ── Relasi ──────────────────────────────────────────────

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'id_alat', 'id_alat');
    }

    public function pengembalian()
    {
        return $this->belongsTo(Pengembalian::class, 'id_pengembalian', 'id_pengembalian');
    }

    // ── Helper ──────────────────────────────────────────────

    public function isSelesai(): bool
    {
        return $this->status_perbaikan === 'selesai';
    }

    public function isTidakLayak(): bool
    {
        return $this->status_perbaikan === 'tidak_layak';
    }

    public function badgeColor(): string
    {
        return match($this->status_perbaikan) {
            'menunggu'    => 'warning',
            'diperbaiki'  => 'info',
            'selesai'     => 'success',
            'tidak_layak' => 'danger',
            default       => 'secondary',
        };
    }

    public function tingkatColor(): string
    {
        return match($this->tingkat_kerusakan) {
            'ringan' => 'success',
            'sedang' => 'warning',
            'berat'  => 'danger',
            default  => 'secondary',
        };
    }
}
