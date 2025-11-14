@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Edit Transaksi Penjualan Warung Seblak</h2>

    <form action="{{ route('penjualan.update', $penjualan->no_nota) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Pelanggan</label>
            <select name="id_pelanggan" class="form-control" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($pelanggans as $p)
                    <option value="{{ $p->id_pelanggan }}" {{ $penjualan->id_pelanggan == $p->id_pelanggan ? 'selected' : '' }}>{{ $p->nama_pelanggan }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tgl" class="form-control" value="{{ $penjualan->tgl }}" required>
        </div>

        <div class="form-group">
            <label>Total</label>
            <input type="number" name="total" class="form-control" value="{{ $penjualan->total }}" min="0" required>
        </div>

        <div class="form-group">
            <label>Bayar</label>
            <input type="number" name="bayar" class="form-control" value="{{ $penjualan->bayar }}" min="0" required>
        </div>

        <div class="form-group">
            <label>Diskon (%)</label>
            <input type="number" name="diskon" class="form-control" value="{{ $penjualan->diskon }}" min="0">
        </div>

        <div class="form-group">
            <label>Kasir</label>
            <select name="id_kasir" class="form-control" required>
                <option value="">-- Pilih Kasir --</option>
                @foreach($kasirs as $k)
                    <option value="{{ $k->id }}" {{ $penjualan->id_kasir == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="belum bayar" {{ $penjualan->status == 'belum bayar' ? 'selected' : '' }}>Belum Bayar</option>
                <option value="lunas" {{ $penjualan->status == 'lunas' ? 'selected' : '' }}>Lunas</option>
            </select>
        </div>

        <button class="btn btn-primary mt-2">Perbarui</button>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary mt-2">Kembali Ke Penjualan</a>
    </form>
</div>
@endsection
