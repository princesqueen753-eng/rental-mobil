<?php

namespace App\Http\Controllers;

use App\Models\PemilikMobil;
use Illuminate\Http\Request;

class PemilikMobilController extends Controller
{
    public function index()
    {
        $pemilik = PemilikMobil::all();

        return view('pemilik.index', compact('pemilik'));
    }

    public function create()
    {
        return view('pemilik.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pemilik' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required'
        ]);

        PemilikMobil::create($request->all());

        return redirect()->route('pemilik.index')
            ->with('success', 'Data pemilik berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pemilik = PemilikMobil::findOrFail($id);

        return view('pemilik.edit', compact('pemilik'));
    }

    public function update(Request $request, $id)
    {
        $pemilik = PemilikMobil::findOrFail($id);

        $pemilik->update($request->all());

        return redirect()->route('pemilik.index')
            ->with('success', 'Data pemilik berhasil diubah');
    }

    public function destroy($id)
    {
        PemilikMobil::findOrFail($id)->delete();

        return redirect()->route('pemilik.index')
            ->with('success', 'Data pemilik berhasil dihapus');
    }
}
