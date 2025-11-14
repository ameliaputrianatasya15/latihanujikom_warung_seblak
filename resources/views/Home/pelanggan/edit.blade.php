@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Daftar Pelanggan</h2>

    <form action="{{ route('pelanggan.update', $pelanggan->id_pelanggan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" required>
        </div>

        <div class="form-group">
            <label>No Telepon</label>
            <input type="text" name="no_telp" class="form-control" value="{{ old('no_tlep', $pelanggan->no_telp) }}">
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ old('alamat', $pelanggan->alamat) }}</textarea>
        </div>

        <button class="btn btn-primary mt-2">Update</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary mt-2">Kembali Ke pelanggan</a>
    </form>
</div>
@endsection
