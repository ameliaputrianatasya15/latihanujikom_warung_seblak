@extends('layouts.master')
@section('title', 'Data Detail Penjualan')
@section('content')

<div class="content-wrapper">
  <div class="content-header">
      <div class="container-fluid">

          <form action="{{ route('detail_penjualan.store') }}" method="POST" enctype="multipart/form-data">
              @csrf

              {{-- Pilih No Nota --}}
              <div class="mb-3">
                  <label for="no_nota" class="form-label">No Nota</label>
                  <select name="no_nota" id="no_nota" class="form-control @error('no_nota') is-invalid @enderror" required>
                      <option value="">-- Pilih Nota --</option>
                      @foreach($penjualans as $penjualan)
                          <option value="{{ $penjualan->id }}" {{ old('no_nota') == $penjualan->id ? 'selected' : '' }}>
                              {{ $penjualan->id }} - {{ $penjualan->tgl }}
                          </option>
                      @endforeach
                  </select>
                  @error('no_nota')
                      <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
              </div>

              {{-- Pilih Barang --}}
              <div class="mb-3">
                  <label for="id_barang" class="form-label">Barang</label>
                  <select name="id_barang" id="id_barang" class="form-control @error('id_barang') is-invalid @enderror" required>
                      <option value="">-- Pilih Barang --</option>
                      @foreach($barangs as $barang)
                          <option value="{{ $barang->id }}" {{ old('id_barang') == $barang->id ? 'selected' : '' }}>
                              {{ $barang->nama_barang }} - (Harga: {{ number_format($barang->harga, 0, ',', '.') }})
                          </option>
                      @endforeach
                  </select>
                  @error('id_barang')
                      <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
              </div>

              {{-- Harga --}}
              <div class="mb-3">
                  <label for="harga" class="form-label">Harga</label>
                  <input type="number" name="harga" id="harga" value="{{ old('harga') }}" class="form-control @error('harga') is-invalid @enderror" required>
                  @error('harga')
                      <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
              </div>

              {{-- Jumlah --}}
              <div class="mb-3">
                  <label for="jumlah" class="form-label">Jumlah</label>
                  <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah') }}" class="form-control @error('jumlah') is-invalid @enderror" required>
                  @error('jumlah')
                      <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
              </div>

              {{-- Tombol Aksi --}}
              <button class="btn btn-primary" type="submit">Simpan</button>
              <a class="btn btn-warning" href="{{ route('detail_penjualan.index') }}">Kembali ke Index Detail Penjualan</a>
          </form>

      </div>
  </div>
</div>

@endsection
