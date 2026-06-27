<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitoringAlat extends Model
{
    use HasFactory;

    protected $table = 'monitoring_alat';
    protected $primaryKey = 'id_monitoring';

    protected $fillable = ['id_alat', 'tanggal_monitoring', 'jam_penggunaan', 'suhu_mesin', 'getaran_mesin', 'konsumsi_bbm'];

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'id_alat', 'id_alat');
    }
}
