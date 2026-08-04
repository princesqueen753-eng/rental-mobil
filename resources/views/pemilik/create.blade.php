@extends('layouts.app')

@section('content')

<h2>Tambah Pemilik Mobil</h2>

<form action="{{ route('pemilik.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label>Nama Pemilik</label>

        <input type="text"
            name="nama_pemilik"
            class="form-control">

    </div>

    <div class="mb-3">

        <label>Alamat</label>

        <textarea
            name="alamat"
            class="form-control"></textarea>

    </div>

    <div class="mb-3">

        <label>No HP</label>

        <input type="text"
            name="no_hp"
            class="form-control">

    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

    <a href="{{ route('pemilik.index') }}"
        class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection