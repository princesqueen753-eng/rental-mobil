@extends('layouts.app')

@section('content')

<h2>Edit Pelanggan</h2>

<form action="{{ route('pelanggan.update',$pelanggan->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama</label>
        <input type="text"
            name="nama"
            class="form-control"
            value="{{ $pelanggan->nama }}">
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat"
            class="form-control"
            rows="3">{{ $pelanggan->alamat }}</textarea>
    </div>

    <div class="mb-3">
        <label>No HP</label>
        <input type="text"
            name="no_hp"
            class="form-control"
            value="{{ $pelanggan->no_hp }}">
    </div>

    <div class="mb-3">
        <label>No KTP</label>
        <input type="text"
            name="no_ktp"
            class="form-control"
            value="{{ $pelanggan->no_ktp }}">
    </div>

    <button class="btn btn-primary">
        Update
    </button>

    <a href="{{ route('pelanggan.index') }}"
        class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection