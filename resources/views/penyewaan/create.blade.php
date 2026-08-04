@extends('layouts.app')

@section('content')

<h2>Tambah Penyewaan</h2>

<form action="{{ route('penyewaan.store') }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label>Pelanggan</label>

        <select name="pelanggan_id" class="form-control" required>

            <option value="">
                -- Pilih Pelanggan --
            </option>

            @foreach($pelanggan as $p)

            <option value="{{ $p->id }}">

                PLG-{{ str_pad($p->id,3,'0',STR_PAD_LEFT) }}
                -
                {{ $p->nama }}

            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">
        <label>Mobil</label>

        <select name="mobil_id" class="form-control" required>

            <option value="">-- Pilih Mobil --</option>

            @foreach($mobil as $m)

            <option value="{{ $m->id }}">

                {{ $m->plat_nomor }} - {{ $m->nama_mobil }}

            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Tanggal Sewa</label>

        <input type="date"
            name="tanggal_sewa"
            class="form-control"
            required>

    </div>

    <div class="mb-3">

        <label>Tanggal Kembali</label>

        <input type="date"
            name="tanggal_kembali"
            class="form-control"
            required>

    </div>

    <div class="mb-3">
        <label>Bukti Pembayaran DP</label>

        <input
            type="file"
            name="bukti_dp"
            class="form-control"
            accept="image/*"
            required>

        <small class="text-muted">
            Upload foto bukti transfer DP (80%).
        </small>
    </div>

    <button class="btn btn-primary">

        Simpan

    </button>

    <a href="{{ route('penyewaan.index') }}"
        class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection