@extends('layouts.app')

@section('content')

<h2>Pengembalian Mobil</h2>

<form action="{{ route('pengembalian.store') }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label>Penyewaan</label>

        <select name="penyewaan_id" class="form-control" required>

            <option value="">-- Pilih Penyewaan --</option>

            @foreach($penyewaan as $p)

            <option value="{{ $p->id }}">

                {{ $p->pelanggan->nama }}
                -
                {{ $p->mobil->merk }}
                {{ $p->mobil->nama_mobil }}

            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Tanggal Dikembalikan</label>

        <input
            type="date"
            name="tanggal_dikembalikan"
            class="form-control"
            required>

    </div>

    <div class="mb-3">

        <label>Bukti Pelunasan</label>

        <input
            type="file"
            name="bukti_pelunasan"
            class="form-control"
            accept="image/*"
            required>

    </div>

    <button class="btn btn-primary">

        Simpan

    </button>

    <a href="{{ route('pengembalian.index') }}"
        class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection