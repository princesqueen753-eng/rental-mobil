@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Data Pengembalian</h2>

    <a href="{{ route('pengembalian.create') }}"
        class="btn btn-primary">

        + Pengembalian

    </a>

</div>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<table class="table table-bordered table-hover">

    <thead class="table-dark">

        <tr>

            <th>No</th>
            <th>ID Sewa</th>
            <th>Pelanggan</th>
            <th>Mobil</th>
            <th>Pengembalian</th>
            <th>Keterlambatan</th>
            <th>Total Bayar</th>
            <th>Bukti Pelunasan</th>
            <th width="160">Aksi</th>

        </tr>

    </thead>

    <tbody>

        @forelse($pengembalian as $p)

        @php

        $hari = floor(
        (strtotime($p->tanggal_dikembalikan) -
        strtotime($p->penyewaan->tanggal_kembali))
        /86400
        );

        if($hari < 0){
            $hari=0;
            }

            $totalBayar=$p->penyewaan->sisa_bayar + $p->denda;

            @endphp

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>
                    <strong>
                        SW-{{ str_pad($p->penyewaan_id,3,'0',STR_PAD_LEFT) }}
                    </strong>
                </td>

                <td>

                    {{ $p->penyewaan->pelanggan->nama }}

                    <br>

                    <small class="text-muted">
                        ID :
                        PLG-{{ str_pad($p->penyewaan->pelanggan->id,3,'0',STR_PAD_LEFT) }}
                    </small>

                </td>

                <td>

                    <strong>
                        {{ $p->penyewaan->mobil->merk }}
                    </strong>

                    {{ $p->penyewaan->mobil->nama_mobil }}

                    <br>

                    <small class="text-muted">
                        {{ $p->penyewaan->mobil->plat_nomor }}
                    </small>

                </td>

                <td>

                    <small class="text-muted">
                        Perjanjian
                    </small>

                    <br>

                    {{ date('d-m-Y',strtotime($p->penyewaan->tanggal_kembali)) }}

                    <hr class="m-1">

                    <small class="text-muted">
                        Dikembalikan
                    </small>

                    <br>

                    {{ date('d-m-Y',strtotime($p->tanggal_dikembalikan)) }}

                </td>

                <td>

                    @if($hari==0)

                    <span class="text-success">

                        0 Hari

                    </span>

                    <br>

                    <small>

                        Tidak Ada Denda

                    </small>

                    @else

                    <strong>

                        {{ $hari }} Hari

                    </strong>

                    <br>

                    <small class="text-danger">

                        Rp {{ number_format($p->denda,0,',','.') }}

                    </small>

                    @endif

                </td>

                <td>

                    <strong>

                        Rp {{ number_format($totalBayar,0,',','.') }}

                    </strong>

                </td>

                <td>

                    @if($p->bukti_pelunasan)

                    <a href="{{ asset('storage/'.$p->bukti_pelunasan) }}"
                        target="_blank">

                        <img src="{{ asset('storage/'.$p->bukti_pelunasan) }}"
                            width="80"
                            class="img-thumbnail">

                    </a>

                    @else

                    <span class="text-muted">
                        Belum ada
                    </span>

                    @endif

                </td>

                <td>

                    <form action="{{ route('pengembalian.destroy',$p->id) }}"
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

                <td colspan="9" class="text-center">

                    Belum ada data pengembalian.

                </td>

            </tr>

            @endforelse

    </tbody>

</table>

@endsection