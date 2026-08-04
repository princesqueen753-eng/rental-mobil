<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'alamat',
        'no_hp',
        'foto_ktp'
    ];

    public function penyewaan()
    {
        return $this->hasMany(Penyewaan::class);
    }
}
