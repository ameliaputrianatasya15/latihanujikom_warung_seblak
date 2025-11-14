@extends('layouts.master')

@section('content')
<div class="container mt-4">

    <h2 class="mb-3">Daftar Transaksi Penjualan Warung Seblak</h2>

    {{-- Pesan Sukses --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol Tambah --}}
    <div class="mb-3">
        <a href="{{ route('penjualan.create') }}" class="btn btn-success">+ Tambah Transaksi</a>
    </div>

    {{-- Tabel Data --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>No Nota</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Diskon (%)</th>
                    <th>Kasir</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penjualans as $p)
                    <tr>
                        <td>{{ $p->no_nota }}</td>
                        <td>{{ $p->pelanggan->nama_pelanggan ?? 'Tidak Ada' }}</td>
                        <td>{{ $p->tgl }}</td>
                        <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($p->bayar, 0, ',', '.') }}</td>
                        <td>{{ $p->diskon }}%</td>
                        <td>{{ $p->kasir->name ?? 'Tidak Diketahui' }}</td>
                        <td>
                            @if($p->status == 'lunas')
                                <span class="badge bg-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Transaksi sudah dibayar">Lunas</span>
                            @else
                                <span class="badge bg-warning text-dark" data-bs-toggle="tooltip" data-bs-placement="top" title="Transaksi belum dibayar">Belum Bayar</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('penjualan.edit', $p->no_nota) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('penjualan.destroy', $p->no_nota) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">Belum ada data penjualan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $penjualans->links() }}
    </div>
</div>
@endsection
