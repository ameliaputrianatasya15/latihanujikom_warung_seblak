@extends('layouts.master')
@section('title', 'Edit Barang')
@section('content')

<div class="content-wrapper">
 <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3>Halaman Edit Data Barang</h3>
                        <a class="btn btn-info" href="/barang">Kembali</a>
                </div>
                <div class="card-body">
        <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                @if (isset($barang->gambar) && !empty($barang->gambar))
                    <img src="{{ url('image/' . $barang->gambar) }}" alt="" class="rounded"
                        style="width: 100%; max-width: 100px; height: auto;">
                @else
                    <img src="{{ url('image/nophoto.jpg') }}" alt="" class="rounded"
                        style="width: 100%; max-width: 100px; height: auto;">
                @endif
            <label for="" class="form-label">Gambar</label>
            <input type="file" class="form-control" name="gambar" id="gambar" aria-describedby="helpId" placeholder="" />
            @error('id_barang')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
        </div>
         <div class="mb-3">
            <label for="" class="form-label">Nama Barang</label>
            <input type="text" class="form-control" name="nama_barang" id="nama_barang"
            value="{{ old('nama_barang') }}" />
            @error('nama_barang')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Harga</label>
            <input type="number" class="form-control" name="harga" id="harga"
            value="{{ old('harga') }}" />
            @error('harga')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Satuan</label>
            <input type="number" class="form-control" name="satuan" id="satuan"
            value="{{ old('satuan') }}" />
            @error('satuan')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Stok</label>
            <input type="number" class="form-control" name="stok" id="stok"
            value="{{ old('stok') }}" />
            @error('stok')
                <div class="alert alert-danger mt-2">{{ $message }}
                </div>
            @enderror
        </div>
        <button type="sumbit" class="btn btn-primary">Update</button>
        <a class="btn btn-warning" href="{{ route('barang.index') }}">Kembali ke Index Barang</a>
               </form>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
</div>
    </section>
    <!-- /.content -->
  </div>
  @endsection
