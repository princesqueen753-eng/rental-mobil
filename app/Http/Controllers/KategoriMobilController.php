<?php

namespace App\Http\Controllers;

use App\Models\KategoriMobil;
use Illuminate\Http\Request;

class KategoriMobilController extends Controller
{
    public function index()
    {
        $kategori = KategoriMobil::all();
        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        KategoriMobil::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect('/kategori')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kategori = KategoriMobil::findOrFail($id);

        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriMobil::findOrFail($id);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect('/kategori')
            ->with('success', 'Data berhasil diubah');
    }

    public function destroy($id)
    {
        $kategori = KategoriMobil::findOrFail($id);

        $kategori->delete();

        return redirect('/kategori')
            ->with('success', 'Data berhasil dihapus');
    }
}
