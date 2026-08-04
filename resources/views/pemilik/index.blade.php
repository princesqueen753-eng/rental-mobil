@extends('layouts.app')

@section('content')

<h2>Data Pemilik Mobil</h2>

<a href="{{ route('pemilik.create') }}"
    class="btn btn-primary float-end mb-3">
    + Tambah Pemilik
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
            <th>ID Pemilik</th>
            <th>Nama Pemilik</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th width="170">Aksi</th>

        </tr>

    </thead>

    <tbody>

        @forelse($pemilik as $p)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>
                PM{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}
            </td>

            <td>{{ $p->nama_pemilik }}</td>

            <td>{{ $p->alamat }}</td>

            <td>{{ $p->no_hp }}</td>

            <td>

                <a href="{{ route('pemilik.edit',$p->id) }}"
                    class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('pemilik.destroy',$p->id) }}"
                    method="POST"
                    style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="6" class="text-center">
                Belum ada data pemilik.
            </td>

        </tr>

        @endforelse

    </tbody>

</table>

@endsection