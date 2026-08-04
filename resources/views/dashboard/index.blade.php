@extends('layouts.app')

@section('content')

<h2>Dashboard</h2>

<div class="row mt-4">

    <div class="col-md-3">

        <div class="card text-bg-primary">

            <div class="card-body">

                <h5>Total Mobil</h5>

                <h2>{{ $totalMobil }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card text-bg-success">

            <div class="card-body">

                <h5>Pelanggan</h5>

                <h2>{{ $totalPelanggan }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card text-bg-warning">

            <div class="card-body">

                <h5>Penyewaan</h5>

                <h2>{{ $totalPenyewaan }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card text-bg-danger">

            <div class="card-body">

                <h5>Pengembalian</h5>

                <h2>{{ $totalPengembalian }}</h2>

            </div>

        </div>

    </div>

</div>

@endsection