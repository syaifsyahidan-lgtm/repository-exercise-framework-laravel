<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // READ: Menampilkan semua data
    public function index()
    {
        $barangs = Barang::latest()->get();
        return view('barang.index', compact('barangs'));
    }

    // CREATE: Menampilkan form tambah
    public function create()
    {
        return view('barang.create');
    }

    // CREATE: Menyimpan data ke database
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang|max:20',
            'nama_barang' => 'required|max:100',
            'kategori'    => 'required',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|integer|min:0',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    // UPDATE: Menampilkan form edit
    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    // UPDATE: Memperbarui data di database
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang' => 'required|max:20|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required|max:100',
            'kategori'    => 'required',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|integer|min:0',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    // DELETE: Menghapus data
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}