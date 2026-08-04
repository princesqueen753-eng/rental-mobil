@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Data Kategori Mobil</h2>

    <a href="{{ route('kategori.create') }}" class="btn btn-primary">
        <i class="fa fa-plus"></i> Tambah Data
    </a>

</div>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<table class="table table-bordered table-striped">

    <thead class="table-dark">

        <tr>
            <th width="80">No</th>
            <th>Nama Kategori</th>
            <th width="180">Aksi</th>
        </tr>

    </thead>

    <tbody>

        @forelse($kategori as $item)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->nama_kategori }}</td>

            <td>

                <a href="{{ route('kategori.edit',$item->id) }}"
                    class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="{{ route('kategori.destroy',$item->id) }}"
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

            <td colspan="3" class="text-center">

                Belum ada data kategori.

            </td>

        </tr>

        @endforelse

    </tbody>

</table>

@endsection