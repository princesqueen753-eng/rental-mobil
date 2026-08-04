@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Data Mobil</h2>

    <a href="{{ route('mobil.create') }}" class="btn btn-primary">
        <i class="fa fa-plus"></i> Tambah Data
    </a>

</div>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<table class="table table-bordered">

    <thead class="table-dark">

        <tr>
            <th>No</th>
            <th>Pemilik</th>
            <th>Kategori</th>
            <th>Merk</th>
            <th>Nama Mobil</th>
            <th>Plat</th>
            <th>Tahun</th>
            <th>Harga/Hari</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

    </thead>

    <tbody>

        @forelse($mobil as $m)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $m->pemilik->nama_pemilik }}</td>

            <td>{{ $m->kategori->nama_kategori }}</td>

            <td>{{ $m->merk }}</td>

            <td>{{ $m->nama_mobil }}</td>

            <td>{{ $m->plat_nomor }}</td>

            <td>{{ $m->tahun }}</td>

            <td>Rp {{ number_format($m->harga_sewa,0,',','.') }}</td>

            <td>{{ ucfirst($m->status) }}</td>

            <td>

                <a href="{{ route('mobil.edit',$m->id) }}"
                    class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="{{ route('mobil.destroy',$m->id) }}"
                    method="POST"
                    style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus data?')">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="10" class="text-center">

                Belum ada data mobil.

            </td>

        </tr>

        @endforelse

    </tbody>

</table>

@endsection