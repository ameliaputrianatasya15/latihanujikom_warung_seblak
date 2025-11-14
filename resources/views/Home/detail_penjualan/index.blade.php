@extends('layouts.master')
@section('title', 'Detail Penjualan')
@section('content')

<div class="content-wrapper">
  <div class="content-header">
      <div class="container-fluid">
          <div class="row mb-2">
              <div class="col-sm-6">
                  <h1 class="m-0">Data Detail Penjualan</h1>
                  <a class="btn btn-primary" href="{{ route('detail_penjualan.create') }}">
                      <i class="bi bi-plus-circle"></i> Tambah Detail Penjualan
                  </a>
              </div>
              <div class="col-sm-6">
                  <ol class="breadcrumb float-sm-right">
                      <li class="breadcrumb-item"><a href="#">Home</a></li>
                      <li class="breadcrumb-item active">Detail Penjualan</li>
                  </ol>
              </div>
          </div>
      </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Daftar Detail Penjualan</h3>
        </div>

        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>No Nota</th>
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($details as $detail)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $detail->penjualan->id ?? '-' }}</td>
                <td>{{ $detail->penjualan->tgl ?? '-' }}</td>
                <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                <td>{{ $detail->jumlah }}</td>
                <td>Rp {{ number_format($detail->harga * $detail->jumlah, 0, ',', '.') }}</td>
                <td>
                  <a href="{{ route('detail_penjualan.edit', $detail->id) }}" class="btn btn-warning btn-sm">Edit</a>
                  <form action="{{ route('detail_penjualan.destroy', $detail->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center">Tidak ada data</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

@endsection
