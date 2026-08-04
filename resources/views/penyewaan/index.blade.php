@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Data Penyewaan</h2>

    <a href="{{ route('penyewaan.create') }}" class="btn btn-primary">
        + Tambah Penyewaan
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

        <tr>
            <th>No</th>
            <th>ID Sewa</th>
            <th>Pelanggan</th>

            <th>Mobil</th>
            <th>Periode Sewa</th>
            <th>Total</th>

            <th>Status Bayar</th>
            <th>Bukti DP</th>
            <th>Status Sewa</th>
            <th>Aksi</th>
        </tr>

    </thead>

    <tbody>

        @forelse($penyewaan as $p)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>
                SW-{{ str_pad($p->id,3,'0',STR_PAD_LEFT) }}
            </td>

            <td>
                {{ $p->pelanggan->nama }}
                <br>
                <small class="text-muted">
                    PL-{{ str_pad($p->pelanggan->id,3,'0',STR_PAD_LEFT) }}
                </small>
            </td>

            <td>
                <strong>{{ $p->mobil->merk }}</strong>
                {{ $p->mobil->nama_mobil }}
                <br>
                <small class="text-muted">
                    {{ $p->mobil->plat_nomor }}
                </small>
            </td>

            <td>
                {{ date('d-m-Y',strtotime($p->tanggal_sewa)) }}
                <br>
                s/d
                <br>
                {{ date('d-m-Y',strtotime($p->tanggal_kembali)) }}
            </td>

            <td>
                Rp {{ number_format($p->total_harga,0,',','.') }}
            </td>

            <td>
                @if($p->status_pembayaran=='Lunas')
                <span class="badge bg-success">Lunas</span>
                @else
                <span class="badge bg-danger">Belum Lunas</span>
                @endif
            </td>

            <td>
                @if($p->bukti_dp)
                <a href="{{ asset('storage/'.$p->bukti_dp) }}"
                    target="_blank"
                    class="btn btn-info btn-sm">

                    Lihat

                </a>
                @else

                -

                @endif
            </td>

            <td>
                @if($p->status=='disewa')
                <span class="badge bg-warning text-dark">Disewa</span>
                @else
                <span class="badge bg-success">Selesai</span>
                @endif
            </td>

            <td>

                <a href="{{ route('penyewaan.edit',$p->id) }}"
                    class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('penyewaan.destroy',$p->id) }}"
                    method="POST"
                    style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus data?')">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="8" class="text-center">

                Belum ada data penyewaan.

            </td>

        </tr>

        @endforelse

    </tbody>

</table>

@endsection