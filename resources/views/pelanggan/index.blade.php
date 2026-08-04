@extends('layouts.app')

@section('content')

<h2>Data Pelanggan</h2>

<a href="{{ route('pelanggan.create') }}"
    class="btn btn-primary float-end mb-3">
    + Tambah Data
</a>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<table class="table table-bordered">

    <thead class="table-dark">

        <tr>

            <th>No</th>
            <th>ID Pelanggan</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Foto KTP</th>
            <th>Aksi</th>

        </tr>

    </thead>

    <tbody>

        @forelse($pelanggan as $p)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>
                PL{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}
            </td>

            <td>{{ $p->nama }}</td>
            <td>{{ $p->jenis_kelamin }}</td>
            <td>{{ $p->alamat }}</td>
            <td>{{ $p->no_hp }}</td>

            <td>
                @if($p->foto_ktp)
                <img src="{{ asset('storage/ktp/'.$p->foto_ktp) }}"
                    width="90"
                    class="img-thumbnail">
                @else
                Tidak ada
                @endif
            </td>

            <td>

                <a href="{{ route('pelanggan.edit',$p->id) }}"
                    class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="{{ route('pelanggan.destroy',$p->id) }}"
                    method="POST"
                    style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus data?')">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="8" class="text-center">

                Belum ada data pelanggan.

            </td>

        </tr>

        @endforelse

    </tbody>

</table>

@endsection