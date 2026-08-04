@extends('layouts.app')

@section('content')

<h2>Edit Data Mobil</h2>

<form action="{{ route('mobil.update',$mobil->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Pemilik Mobil</label>

        <select name="pemilik_id" class="form-control">

            @foreach($pemilik as $p)

            <option value="{{ $p->id }}"
                {{ $mobil->pemilik_id == $p->id ? 'selected' : '' }}>

                {{ $p->nama_pemilik }}

            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">
        <label>Kategori</label>

        <select name="kategori_id" class="form-control">

            @foreach($kategori as $k)

            <option value="{{ $k->id }}"
                {{ $mobil->kategori_id == $k->id ? 'selected' : '' }}>

                {{ $k->nama_kategori }}

            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">
        <label>Merk</label>

        <input type="text"
            name="merk"
            class="form-control"
            value="{{ $mobil->merk }}">
    </div>

    <div class="mb-3">
        <label>Nama Mobil</label>

        <input type="text"
            name="nama_mobil"
            class="form-control"
            value="{{ $mobil->nama_mobil }}">
    </div>

    <div class="mb-3">
        <label>Plat Nomor</label>

        <input type="text"
            name="plat_nomor"
            class="form-control"
            value="{{ $mobil->plat_nomor }}">
    </div>

    <div class="mb-3">
        <label>Tahun</label>

        <input type="number"
            name="tahun"
            class="form-control"
            value="{{ $mobil->tahun }}">
    </div>

    <div class="mb-3">
        <label>Harga Sewa</label>

        <input type="number"
            name="harga_sewa"
            class="form-control"
            value="{{ $mobil->harga_sewa }}">
    </div>

    <div class="mb-3">
        <label>Status</label>

        <select name="status" class="form-control">

            <option value="tersedia"
                {{ $mobil->status == 'tersedia' ? 'selected' : '' }}>
                Tersedia
            </option>

            <option value="disewa"
                {{ $mobil->status == 'disewa' ? 'selected' : '' }}>
                Disewa
            </option>

        </select>

    </div>

    <button class="btn btn-primary">
        Update
    </button>

    <a href="{{ route('mobil.index') }}"
        class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection