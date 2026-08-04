<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $fillable = [
        'penyewaan_id',
        'tanggal_dikembalikan',
        'denda',
        'bukti_pelunasan'
    ];
    public function penyewaan()
    {
        return $this->belongsTo(Penyewaan::class);
    }
}
