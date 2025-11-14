<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PenjualanController extends Controller
{
    /**
     * Tampilkan daftar transaksi penjualan
     */
    public function index()
    {
        // Ambil data penjualan dengan relasi, disertai pagination
        $penjualans = Penjualan::with(['pelanggan', 'kasir'])->latest()->paginate(10);
        return view('home.penjualan.index', compact('penjualans'));
    }

    /**
     * Tampilkan form tambah transaksi penjualan
     */
    public function create()
    {
        // Ambil data pelanggan dan kasir (kasir adalah pengguna yang login)
        $pelanggans = Pelanggan::all();
        $kasirs = User::all(); // Misalnya kasir adalah pengguna yang punya role tertentu
        return view('home.penjualan.create', compact('pelanggans', 'kasirs'));
    }

    /**
     * Simpan transaksi penjualan baru
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'no_nota' => 'required|unique:penjualans',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'total' => 'required|numeric',
            'bayar' => 'required|numeric',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'status' => 'required|string',
            'kasir_id' => 'required|exists:users,id',
            'tgl' => 'required|date',
        ]);

        // Hitung total setelah diskon
        $diskon = $validated['diskon'] ?? 0;
        $total = $validated['total'];
        $total_setelah_diskon = $total - (($diskon / 100) * $total); // Menghitung diskon

        // Simpan transaksi penjualan
        Penjualan::create([
            'no_nota' => $validated['no_nota'],
            'pelanggan_id' => $validated['pelanggan_id'],
            'total' => $total_setelah_diskon,  // Simpan total setelah diskon
            'bayar' => $validated['bayar'],
            'diskon' => $diskon,
            'status' => $validated['status'],
            'kasir_id' => $validated['kasir_id'],
            'tgl' => $validated['tgl'],
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    /**
     * Tampilkan form edit transaksi penjualan
     */
    public function edit($no_nota)
    {
        // Ambil data transaksi penjualan berdasarkan no_nota
        $penjualan = Penjualan::with(['pelanggan', 'kasir'])->where('no_nota', $no_nota)->firstOrFail();

        // Ambil data pelanggan dan kasir untuk form select
        $pelanggans = Pelanggan::all();
        $kasirs = User::all();
        return view('penjualan.edit', compact('penjualan', 'pelanggans', 'kasirs'));
    }

    /**
     * Update transaksi penjualan
     */
    public function update(Request $request, $no_nota)
    {
        // Validasi input
        $validated = $request->validate([
            'no_nota' => 'required|unique:penjualans,no_nota,' . $no_nota . ',no_nota',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'total' => 'required|numeric',
            'bayar' => 'required|numeric',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'status' => 'required|string',
            'kasir_id' => 'required|exists:users,id',
            'tgl' => 'required|date',
        ]);

        // Hitung total setelah diskon
        $diskon = $validated['diskon'] ?? 0;
        $total = $validated['total'];
        $total_setelah_diskon = $total - (($diskon / 100) * $total);  // Menghitung diskon

        // Cari data transaksi penjualan berdasarkan no_nota
        $penjualan = Penjualan::where('no_nota', $no_nota)->firstOrFail();

        // Update transaksi penjualan
        $penjualan->update([
            'pelanggan_id' => $validated['pelanggan_id'],
            'total' => $total_setelah_diskon, // Total setelah diskon
            'bayar' => $validated['bayar'],
            'diskon' => $diskon,
            'status' => $validated['status'],
            'kasir_id' => $validated['kasir_id'],
            'tgl' => $validated['tgl'],
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Hapus transaksi penjualan
     */
    public function destroy($no_nota)
    {
        // Cari data transaksi berdasarkan no_nota dan hapus
        $penjualan = Penjualan::where('no_nota', $no_nota)->firstOrFail();
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
