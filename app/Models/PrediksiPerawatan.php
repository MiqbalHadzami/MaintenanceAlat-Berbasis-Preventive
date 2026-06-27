<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrediksiPerawatan extends Model
{
    use HasFactory;

    protected $table = 'prediksi_perawatan';
    protected $primaryKey = 'id_prediksi';

    protected $fillable = ['id_alat', 'tanggal_prediksi', 'saran_perawatan', 'probabilitas_kerusakan'];

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'id_alat', 'id_alat');
    }
}
