@extends('layouts.app')

@section('content')

<h2>Tambah Pelanggan</h2>

<form action="{{ route('pelanggan.store') }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label>Nama</label>
        <input type="text"
            name="nama"
            class="form-control"
            required>
    </div>

    <div class="mb-3">
        <label>Jenis Kelamin</label>

        <select name="jenis_kelamin"
            class="form-control"
            required>

            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>

        </select>
    </div>

    <div class="mb-3">
        <label>Alamat</label>

        <textarea name="alamat"
            class="form-control"
            rows="3"
            required></textarea>
    </div>

    <div class="mb-3">
        <label>No HP</label>

        <input type="text"
            name="no_hp"
            class="form-control"
            required>
    </div>



    <div class="mb-3">
        <label>Foto KTP</label>

        <input type="file"
            name="foto_ktp"
            class="form-control"
            accept=".jpg,.jpeg,.png"
            required>
    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

    <a href="{{ route('pelanggan.index') }}"
        class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection