<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailPenjualan;
use App\Models\Barang;
use App\Models\Penjualan;

class DetailPenjualanController extends Controller
{
    public function index()
    {
        $details = DetailPenjualan::with('barang')->latest()->paginate(10);
        return view('home.detail_penjualan.index', compact('details'));
    }

    public function create()
    {
        $penjualans = Penjualan::all(); // untuk dropdown pilih barang
        $barangs = Barang::all(); // untuk dropdown pilih barang
        return view('home.detail_penjualan.create', compact('barangs','penjualans'));


    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_nota' => 'required|string|max:50',
            'id_barang' => 'required|exists:barangs,id',
            'harga' => 'required|numeric|min:0',
            'jumlah' => 'required|integer|min:1',
        ]);

        DetailPenjualan::create($validated);

        return redirect()->route('detail_penjualan.index')->with('success', 'Detail penjualan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $detail = DetailPenjualan::findOrFail($id);
        $barangs = Barang::all();
        return view('detail_penjualan.edit', compact('detail', 'barangs'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'no_nota' => 'required|string|max:50',
            'id_barang' => 'required|exists:barangs,id',
            'harga' => 'required|numeric|min:0',
            'jumlah' => 'required|integer|min:1',
        ]);

        $detail = DetailPenjualan::findOrFail($id);
        $detail->update($validated);

        return redirect()->route('detail_penjualan.index')->with('success', 'Detail penjualan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $detail = DetailPenjualan::findOrFail($id);
        $detail->delete();
        return redirect()->route('detail_penjualan.index')->with('success', 'Detail penjualan berhasil dihapus.');
    }
}
