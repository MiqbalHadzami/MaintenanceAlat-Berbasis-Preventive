<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perawatan extends Model
{
    use HasFactory;

    protected $table = 'perawatan';
    protected $primaryKey = 'id_perawatan';

    protected $fillable = [
        'id_alat',
        'tanggal_perawatan',
        'biaya_perawatan',
        'keterangan',
        'jenis_perawatan',
        'status_perawatan',
        'jam_servis',
        'teknisi'
    ];

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'id_alat', 'id_alat');
    }
}
