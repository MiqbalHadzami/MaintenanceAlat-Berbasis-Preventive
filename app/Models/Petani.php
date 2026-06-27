<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petani extends Model
{
    use HasFactory;

    protected $table = 'petani';
    protected $primaryKey = 'id_petani';

    protected $fillable = ['id_user', 'nama_petani', 'alamat', 'no_hp', 'email'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function penyewaan()
    {
        return $this->hasMany(Penyewaan::class, 'id_petani', 'id_petani');
    }
}
