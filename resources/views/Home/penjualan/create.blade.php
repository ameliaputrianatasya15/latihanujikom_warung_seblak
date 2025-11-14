@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Tambah Transaksi Penjualan Warung Seblak</h2>

    <form action="{{ route('penjualan.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Pelanggan</label>
            <select name="id_pelanggan" class="form-control" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($pelanggans as $p)
                    <option value="{{ $p->id_pelanggan }}">{{ $p->nama_pelanggan }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tgl" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Total</label>
            <input type="number" name="total" class="form-control" min="0" required>
        </div>

        <div class="form-group">
            <label>Bayar</label>
            <input type="number" name="bayar" class="form-control" min="0" required>
        </div>

        <div class="form-group">
            <label>Diskon (%)</label>
            <input type="number" name="diskon" class="form-control" min="0">
        </div>

        <div class="form-group">
            <label>Kasir</label>
            <select name="id_kasir" class="form-control" required>
                <option value="">-- Pilih Kasir --</option>
                @foreach($kasirs as $k)
                    <option value="{{ $k->id }}" {{ old('id_kasir') == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="belum bayar">Belum Bayar</option>
                <option value="lunas" {{ old('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
            </select>
        </div>

        <button class="btn btn-primary mt-2">Simpan</button>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary mt-2">Kembali Ke penjualan</a>
    </form>
</div>
@endsection
