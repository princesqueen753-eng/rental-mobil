<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $fillable = [
        'pemilik_id',
        'kategori_id',
        'merk',
        'nama_mobil',
        'plat_nomor',
        'tahun',
        'harga_sewa',
        'status'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriMobil::class);
    }

    public function pemilik()
    {
        return $this->belongsTo(PemilikMobil::class);
    }

    public function penyewaan()
    {
        return $this->hasMany(Penyewaan::class);
    }
}
