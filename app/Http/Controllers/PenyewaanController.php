<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Penyewaan;
use Illuminate\Http\Request;

class PenyewaanController extends Controller
{
    public function index()
    {
        $penyewaan = Penyewaan::with([
            'mobil.pemilik',
            'pelanggan'
        ])->get();

        return view('penyewaan.index', compact('penyewaan'));
    }

    public function create()
    {
        $mobil = Mobil::where('status', 'tersedia')->get();

        $pelanggan = Pelanggan::all();

        return view('penyewaan.create', compact('mobil', 'pelanggan'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'pelanggan_id' => 'required',
            'mobil_id' => 'required',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'bukti_dp' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $mobil = Mobil::findOrFail($request->mobil_id);

        $hari = (strtotime($request->tanggal_kembali) - strtotime($request->tanggal_sewa)) / 86400;

        if ($hari <= 0) {
            $hari = 1;
        }

        $total = $hari * $mobil->harga_sewa;

        $dp = $total * 0.8;

        $sisa = $total - $dp;

        $buktiDP = $request->file('bukti_dp')
            ->store('dp', 'public');

        Penyewaan::create([
            'mobil_id' => $request->mobil_id,
            'pelanggan_id' => $request->pelanggan_id,
            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_kembali' => $request->tanggal_kembali,
            'total_harga' => $total,
            'dp' => $dp,
            'sisa_bayar' => $sisa,
            'status_pembayaran' => 'Belum Lunas',
            'bukti_dp' => $buktiDP,
            'status' => 'disewa'
        ]);

        $mobil->update([
            'status' => 'disewa'

        ]);

        return redirect()->route('penyewaan.index')
            ->with('success', 'Penyewaan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $penyewaan = Penyewaan::findOrFail($id);

        $mobil = Mobil::all();

        $pelanggan = Pelanggan::all();

        return view('penyewaan.edit', compact('penyewaan', 'mobil', 'pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $penyewaan = Penyewaan::findOrFail($id);

        $penyewaan->update([
            'status' => $request->status
        ]);

        if ($request->status == 'selesai') {
            $penyewaan->mobil->update([
                'status' => 'tersedia'
            ]);
        }

        return redirect()->route('penyewaan.index')
            ->with('success', 'Status penyewaan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $penyewaan = Penyewaan::findOrFail($id);

        Mobil::find($penyewaan->mobil_id)
            ->update([
                'status' => 'tersedia'
            ]);

        $penyewaan->delete();

        return redirect()->route('penyewaan.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
