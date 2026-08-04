@extends('layouts.app')

@section('content')

<h2>Tambah Kategori Mobil</h2>

<div class="card mt-3">

    <div class="card-body">

        <form action="{{ route('kategori.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">Nama Kategori</label>

                <input type="text"
                    name="nama_kategori"
                    class="form-control"
                    required>

            </div>

            <button class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('kategori.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection