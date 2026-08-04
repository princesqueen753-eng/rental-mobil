<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Penyewaan;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'totalMobil' => Mobil::count(),
            'totalPelanggan' => Pelanggan::count(),
            'totalPenyewaan' => Penyewaan::count(),
            'totalPengembalian' => Penyewaan::where('status', 'selesai')->count(),
        ]);
    }
}
