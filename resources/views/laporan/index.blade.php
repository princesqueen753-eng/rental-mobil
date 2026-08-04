@extends('layouts.app')

@section('content')

<h2 class="mb-4">
    Laporan Rental Mobil
</h2>


{{-- Tombol Cetak --}}
<div class="mb-3 no-print">

    <button onclick="window.print()"
        class="btn btn-success">

        <i class="fas fa-print"></i>
        Cetak Laporan

    </button>

</div>

{{-- Filter Laporan --}}
<div class="mb-4 no-print">

    <form method="GET" action="{{ route('laporan.index') }}" class="row">


        <div class="col-md-3">

            <label>
                Tahun
            </label>

            <select name="tahun" class="form-control">

                <option value="">
                    Semua Tahun
                </option>


                @foreach($tahun as $t)

                <option value="{{ $t }}"
                    {{ request('tahun') == $t ? 'selected' : '' }}>

                    {{ $t }}

                </option>

                @endforeach


            </select>

        </div>



        <div class="col-md-3">

            <label>
                Bulan
            </label>


            <select name="bulan" class="form-control">


                <option value="">
                    Semua Bulan
                </option>


                @for($i=1;$i<=12;$i++)

                    <option value="{{ $i }}"
                    {{ request('bulan') == $i ? 'selected' : '' }}>


                    {{ DateTime::createFromFormat('!m',$i)->format('F') }}


                    </option>

                    @endfor


            </select>

        </div>



        <div class="col-md-3 d-flex align-items-end">


            <button class="btn btn-primary me-2">

                Tampilkan

            </button>


            <a href="{{ route('laporan.index') }}"
                class="btn btn-secondary">

                Reset

            </a>


        </div>


    </form>

</div>

<table class="table table-bordered table-hover">

    <thead class="table-dark">

        <tr>

            <th width="50">No</th>
            <th>Pelanggan</th>
            <th>Mobil</th>
            <th>Periode</th>
            <th>Pembayaran</th>
            <th>Bukti</th>
            <th>Status</th>

        </tr>

    </thead>


    <tbody>


        @forelse($laporan as $l)


        <tr>


            <td>
                {{ $loop->iteration }}
            </td>


            {{-- Pelanggan --}}

            <td>

                <strong>
                    {{ $l->pelanggan->nama }}
                </strong>

                <br>

                <small class="text-muted">
                    ID:
                    PLG-{{ str_pad($l->pelanggan->id,3,'0',STR_PAD_LEFT) }}
                </small>

            </td>




            {{-- Mobil --}}

            <td>

                <strong>
                    {{ $l->mobil->merk }}
                    {{ $l->mobil->nama_mobil }}
                </strong>

                <br>

                <small class="text-muted">
                    {{ $l->mobil->plat_nomor }}
                </small>

                <br>

                <small>
                    Pemilik:
                    {{ $l->mobil->pemilik->nama_pemilik }}
                </small>

            </td>




            {{-- Periode --}}

            <td>

                {{ date('d-m-Y',strtotime($l->tanggal_sewa)) }}

                <br>

                s/d

                <br>

                {{ date('d-m-Y',strtotime($l->tanggal_kembali)) }}


                @if($l->pengembalian)

                <hr class="my-1">

                <small class="text-success">
                    Dikembalikan:
                </small>

                <br>

                {{ date('d-m-Y',strtotime($l->pengembalian->tanggal_dikembalikan)) }}

                @endif


            </td>




            {{-- Pembayaran --}}

            <td>

                <strong>
                    Total:
                </strong>

                <br>

                Rp {{ number_format($l->total_harga,0,',','.') }}


                <hr class="my-1">


                <strong>
                    DP:
                </strong>

                <br>

                Rp {{ number_format($l->dp,0,',','.') }}


                <br><br>


                <strong>
                    Sisa:
                </strong>

                <br>

                Rp {{ number_format($l->sisa_bayar,0,',','.') }}



                @if($l->pengembalian)

                <br><br>

                <strong>
                    Denda:
                </strong>

                <br>

                Rp {{ number_format($l->pengembalian->denda,0,',','.') }}

                @endif


            </td>




            {{-- Bukti --}}

            <td class="no-print">


                <a href="{{ asset('storage/'.$l->bukti_dp) }}"
                    target="_blank"
                    class="btn btn-sm btn-primary mb-2">

                    Bukti DP

                </a>


                @if($l->pengembalian && $l->pengembalian->bukti_pelunasan)


                <br>


                <a href="{{ asset('storage/'.$l->pengembalian->bukti_pelunasan) }}"
                    target="_blank"
                    class="btn btn-sm btn-success">

                    Bukti Pelunasan

                </a>


                @else

                <br>

                <span class="text-muted">
                    Belum ada
                </span>

                @endif


            </td>




            {{-- Status --}}

            <td>


                @if($l->status == 'disewa')

                <span class="badge bg-warning">
                    Disewa
                </span>


                @else

                <span class="badge bg-success">
                    Selesai
                </span>

                @endif



                <br><br>


                @if($l->status_pembayaran == 'Lunas')

                <span class="badge bg-success">
                    Lunas
                </span>

                @else

                <span class="badge bg-danger">
                    Belum Lunas
                </span>

                @endif


            </td>


        </tr>


        @empty


        <tr>

            <td colspan="7" class="text-center">

                Belum ada data laporan.

            </td>

        </tr>


        @endforelse


    </tbody>


</table>



<style>
    @media print {

        .no-print {
            display: none !important;
        }


        body {
            font-size: 12px;
        }


        table {
            width: 100%;
        }


        h2 {
            text-align: center;
        }

    }
</style>


@endsection