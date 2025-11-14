@extends('layouts.master')
@section('title', 'Data Barang')
@section('content')


<div class="content-wrapper">


    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Data Barang</h1>
            <a class="btn btn-primary" href="{{ route('barang.create') }}">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Data Barang</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3>Daftar Barang</h3>
                </div>
                <div class="card-body">
               <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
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
        <button type="sumbit" class="btn btn-primary">Sumbit</button>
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
