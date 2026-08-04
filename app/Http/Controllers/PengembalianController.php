<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pengembalian;
use App\Models\Penyewaan;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with([
            'penyewaan.pelanggan',
            'penyewaan.mobil.pemilik'
        ])->get();

        return view(
            'pengembalian.index',
            compact('pengembalian')
        );
    }


    public function create()
    {
        $penyewaan = Penyewaan::with([
            'pelanggan',
            'mobil.pemilik'
        ])
            ->where('status', 'disewa')
            ->get();

        return view(
            'pengembalian.create',
            compact('penyewaan')
        );
    }


    public function store(Request $request)
    {
        // Validasi input
        $request->validate([

            'penyewaan_id' => 'required',

            'tanggal_dikembalikan' =>
            'required|date',

            'bukti_pelunasan' =>
            'required|image|max:2048'

        ]);


        $sewa = Penyewaan::findOrFail(
            $request->penyewaan_id
        );


        // Hitung keterlambatan
        $jatuhTempo = strtotime(
            $sewa->tanggal_kembali
        );

        $kembali = strtotime(
            $request->tanggal_dikembalikan
        );


        $terlambat = floor(
            ($kembali - $jatuhTempo) / 86400
        );


        if ($terlambat < 0) {

            $terlambat = 0;
        }


        // Denda 100.000 per hari
        $denda = $terlambat * 100000;



        // Upload bukti pelunasan
        $buktiPelunasan = $request
            ->file('bukti_pelunasan')
            ->store(
                'bukti_pelunasan',
                'public'
            );



        // Simpan pengembalian
        Pengembalian::create([

            'penyewaan_id' => $sewa->id,

            'tanggal_dikembalikan' =>
            $request->tanggal_dikembalikan,

            'denda' => $denda,

            'bukti_pelunasan' =>
            $buktiPelunasan

        ]);



        // Update status penyewaan dan pembayaran
        $sewa->update([

            'status' => 'selesai',

            'status_pembayaran' => 'Lunas'

        ]);



        // Mobil kembali tersedia
        Mobil::find($sewa->mobil_id)
            ->update([

                'status' => 'tersedia'

            ]);



        return redirect()
            ->route('pengembalian.index')
            ->with(
                'success',
                'Pengembalian berhasil'
            );
    }
}
