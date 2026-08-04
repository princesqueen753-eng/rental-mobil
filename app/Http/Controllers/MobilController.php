<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\KategoriMobil;
use App\Models\PemilikMobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function index()
    {
        $mobil = Mobil::with('kategori', 'pemilik')->get();

        return view('mobil.index', compact('mobil'));
    }

    public function create()
    {
        $kategori = KategoriMobil::all();
        $pemilik = PemilikMobil::all();

        return view('mobil.create', compact('kategori', 'pemilik'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pemilik_id' => 'required',
            'kategori_id' => 'required',
            'merk' => 'required',
            'nama_mobil' => 'required',
            'plat_nomor' => 'required|unique:mobils',
            'tahun' => 'required',
            'harga_sewa' => 'required'
        ]);

        Mobil::create([
            'pemilik_id' => $request->pemilik_id,
            'kategori_id' => $request->kategori_id,
            'merk' => $request->merk,
            'nama_mobil' => $request->nama_mobil,
            'plat_nomor' => $request->plat_nomor,
            'tahun' => $request->tahun,
            'harga_sewa' => $request->harga_sewa,
            'status' => 'tersedia'
        ]);

        return redirect()->route('mobil.index')
            ->with('success', 'Mobil berhasil ditambahkan');
    }

    public function edit($id)
    {
        $mobil = Mobil::findOrFail($id);

        $kategori = KategoriMobil::all();

        $pemilik = PemilikMobil::all();

        return view('mobil.edit', compact(
            'mobil',
            'kategori',
            'pemilik'
        ));
    }

    public function update(Request $request, $id)
    {
        $mobil = Mobil::findOrFail($id);

        $mobil->update([
            'pemilik_id' => $request->pemilik_id,
            'kategori_id' => $request->kategori_id,
            'merk' => $request->merk,
            'nama_mobil' => $request->nama_mobil,
            'plat_nomor' => $request->plat_nomor,
            'tahun' => $request->tahun,
            'harga_sewa' => $request->harga_sewa,
            'status' => $request->status
        ]);

        return redirect()->route('mobil.index')
            ->with('success', 'Mobil berhasil diubah');
    }

    public function destroy($id)
    {
        Mobil::findOrFail($id)->delete();

        return redirect()->route('mobil.index')
            ->with('success', 'Mobil berhasil dihapus');
    }
}
