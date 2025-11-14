@extends('layouts.master')
@section('content')
<div class="container">
    <h2>Daftar Pelanggan Warung Seblak</h2>
    <a href="{{ route('pelanggan.create') }}" class="btn btn-success mb-3">+ Tambah Pelanggan</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Pelanggan</th>
                <th>No Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pelanggan as $p)
                <tr> 
                    <td>{{ $p->nama_pelanggan }}</td>
                    <td>{{ $p->no_telp ?? '-' }}</td>
                    <td>{{ $p->alamat ?? '-' }}</td>
                    <td>
                        <a href="{{ route('pelanggan.edit', $p->id_pelanggan) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form action="{{ route('pelanggan.destroy', $p->id_pelanggan) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination Links -->
    {{ $pelanggan->links() }}
</div>
@endsection
