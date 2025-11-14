<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    /**
     * Tampilkan daftar pelanggan
     */
    public function index()
    {
        // Mengambil data pelanggan dengan pagination 10 per halaman
        $pelanggan = Pelanggan::latest()->paginate(10);
        return view('home.pelanggan.index', compact('pelanggan'));
    }

    /**
     * Form tambah pelanggan baru
     */
    public function create()
    {
        return view('home.pelanggan.create');
    }

    /**
     * Simpan pelanggan baru
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_telp' => 'nullable|string|max:20',  // Validasi untuk no_tlp
            'alamat' => 'nullable|string|max:255',
        ]);

        // Menyimpan data pelanggan baru
        Pelanggan::create($validated);

        // Redirect dengan pesan sukses
        return redirect()->route('home.pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    /**
     * Form edit pelanggan
     */
    public function edit($id_pelanggan)
    {
        // Ambil data pelanggan berdasarkan ID
        $pelanggan = Pelanggan::findOrFail($id_pelanggan);
        return view('home.pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Update data pelanggan
     */
    public function update(Request $request, $id_pelanggan)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_telp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ]);

        // Mencari pelanggan berdasarkan ID dan melakukan update
        $pelanggan = Pelanggan::findOrFail($id_pelanggan);
        $pelanggan->update($validated);

        // Redirect dengan pesan sukses
        return redirect()->route('home.pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Hapus pelanggan
     */
    public function destroy($id_pelanggan)
    {
        // Menghapus pelanggan berdasarkan ID
        $pelanggan = Pelanggan::findOrFail($id_pelanggan);
        $pelanggan->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('home.pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
