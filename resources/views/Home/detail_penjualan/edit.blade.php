@extends('layouts.master')
@section('title', 'Edit Detail Penjualan')
@section('content')

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Edit Detail Penjualan</h1>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <div class="card">
        <div class="card-body">
          <form action="{{ route('detail_penjualan.update', $detail->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
              <label for="no_nota" class="form-label">No Nota</label>
              <select name="no_nota" id="no_nota" class="form-control @error('no_nota') is-invalid @enderror" required>
                <option value="">-- Pilih Nota --</option>
                @foreach($penjualans as $penjualan)
                  <option value="{{ $penjualan->id }}" {{ $penjualan->id == $detail->no_nota ? 'selected' : '' }}>
                    {{ $penjualan->id }} - {{ $penjualan->tgl }}
                  </option>
                @endforeach
              </select>
              @error('no_nota')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="id_barang" class="form-label">Barang</label>
              <select name="id_barang" id="id_barang" class="form-control @error('id_barang') is-invalid @enderror" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($barangs as $barang)
                  <option value="{{ $barang->id }}" {{ $barang->id == $detail->id_barang ? 'selected' : '' }}>
                    {{ $barang->nama_barang }} - (Harga: Rp{{ number_format($barang->harga, 0, ',', '.') }})
                  </option>
                @endforeach
              </select>
              @error('id_barang')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="harga" class="form-label">Harga</label>
              <input type="number" name="harga" id="harga" value="{{ old('harga', $detail->harga) }}" class="form-control @error('harga') is-invalid @enderror" required>
              @error('harga')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="jumlah" class="form-label">Jumlah</label>
              <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', $detail->jumlah) }}" class="form-control @error('jumlah') is-invalid @enderror" required>
              @error('jumlah')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
              @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('detail_penjualan.index') }}" class="btn btn-warning">Kembali</a>

          </form>
        </div>
      </div>
    </div>
  </section>
</div>

@endsection
