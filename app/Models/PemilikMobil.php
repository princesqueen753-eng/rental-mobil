<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemilikMobil extends Model
{
    protected $fillable = [
        'nama_pemilik',
        'alamat',
        'no_hp'
    ];

    public function mobil()
    {
        return $this->hasMany(Mobil::class);
    }
}
