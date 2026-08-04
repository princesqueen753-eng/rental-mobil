@extends('layouts.app')

@section('content')

<h2>Tambah Data Mobil</h2>

<form action="{{ route('mobil.store') }}" method="POST">

    @csrf

    <!-- Pemilik Mobil -->
    <div class="mb-3">
        <label>Pemilik Mobil</label>

        <select name="pemilik_id" class="form-control">

            <option value="">-- Pilih Pemilik --</option>

            @foreach($pemilik as $p)

            <option value="{{ $p->id }}">
                {{ $p->nama_pemilik }}
            </option>

            @endforeach

        </select>
    </div>

    <!-- Kategori -->
    <div class="mb-3">
        <label>Kategori</label>

        <select name="kategori_id" class="form-control">

            <option value="">-- Pilih Kategori --</option>

            @foreach($kategori as $k)

            <option value="{{ $k->id }}">
                {{ $k->nama_kategori }}
            </option>

            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Merk</label>
        <input type="text"
            name="merk"
            class="form-control">
    </div>

    <div class="mb-3">
        <label>Nama Mobil</label>
        <input type="text"
            name="nama_mobil"
            class="form-control">
    </div>

    <div class="mb-3">
        <label>Plat Nomor</label>
        <input type="text"
            name="plat_nomor"
            class="form-control">
    </div>

    <div class="mb-3">
        <label>Tahun</label>
        <input type="number"
            name="tahun"
            class="form-control">
    </div>

    <div class="mb-3">
        <label>Harga Sewa / Hari</label>
        <input type="number"
            name="harga_sewa"
            class="form-control">
    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

    <a href="{{ route('mobil.index') }}"
        class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection