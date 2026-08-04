@extends('layouts.app')

@section('content')

<h2>Edit Penyewaan</h2>

<form action="{{ route('penyewaan.update',$penyewaan->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Status</label>

        <select name="status" class="form-control">

            <option value="disewa"
                {{ $penyewaan->status == 'disewa' ? 'selected' : '' }}>
                Disewa
            </option>

            <option value="selesai"
                {{ $penyewaan->status == 'selesai' ? 'selected' : '' }}>
                Selesai
            </option>

        </select>

    </div>

    <button class="btn btn-primary">
        Update
    </button>

    <a href="{{ route('penyewaan.index') }}"
        class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection