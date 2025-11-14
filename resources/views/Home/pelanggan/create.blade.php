@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Tambah Pelanggan Warung Seblak</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('pelanggan.store') }}" method="POST">
        @csrf 
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan') }}" required>
        </div>

        <div class="form-group">
            <label>No Telepon</label>
            <input type="text" name="no_telp" class="form-control" value="{{ old('no_telp') }}">
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ old('alamat') }}</textarea>
        </div>

        <button class="btn btn-primary mt-2">Simpan</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary mt-2">Kembali Ke Pelanggan</a>
    </form>
</div>
@endsection
