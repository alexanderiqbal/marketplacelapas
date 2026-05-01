<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {

        $kategori = KategoriProduk::all();

        return view('admin.kategori', compact('kategori'));
    }

    public function simpan(Request $request)
    {

        $request->validate([
            'nama' => 'required|string',

        ]);
        $kategori = new KategoriProduk();
        $kategori->nama_kategori = $request->nama;
        $saved = $kategori->save();

        // Cek apakah data berhasil disimpan
        if ($saved) {
            // Jika berhasil disimpan, redirect dengan pesan sukses
            return redirect()->route('admin.kategori')->with('success', 'Data Kategori berhasil disimpan!');
        } else {
            // Jika gagal disimpan, kembali dengan pesan error
            return redirect()->route('admin.kategori')->with('error', 'Gagal menyimpan data Kategori.');
        }
    }

    public function edit(Request $request, $id)
    {
        $supir = KategoriProduk::findOrFail($id);
        $supir->update([
            'nama_kategori' => $request->kategori,
        ]);

        return redirect()->route('admin.kategori')->with('success', 'Data berhasil diperbarui');
    }

    public function hapus($id)
    {
        $kategori = KategoriProduk::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin.kategori')->with('success', 'Data Kategori berhasil dihapus.');
    }
}
