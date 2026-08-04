<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penyewaan::with([
            'pelanggan',
            'mobil.pemilik',
            'pengembalian'
        ]);


        if ($request->bulan) {

            $query->whereMonth(
                'tanggal_sewa',
                $request->bulan
            );
        }


        if ($request->tahun) {

            $query->whereYear(
                'tanggal_sewa',
                $request->tahun
            );
        }


        $laporan = $query->get();


        $tahun = Penyewaan::selectRaw(
            'YEAR(tanggal_sewa) as tahun'
        )
            ->groupBy('tahun')
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');


        return view(
            'laporan.index',
            compact(
                'laporan',
                'tahun'
            )
        );
    }
}
