<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\ModelProduk;
use App\Models\OptionalProduk;
use Illuminate\Http\Request;

class OptionalProdukController extends Controller
{
    public function index($id)
    {

        $produk = ModelProduk::findOrFail($id);

        $optional = OptionalProduk::where('produk_id', $id)->get();

        return view('admin.varianproduk', compact('produk', 'optional'));

    }

    public function store(Request $request, $id)
    {
        // Validate input
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:1'
        ]);
        $idproduk = $id;

        $saved = OptionalProduk::create([
            'produk_id' => $idproduk,
            'nama_optional' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok
        ]);
        if ($saved) {
            return redirect()->route('admin.optional', $idproduk)->with('success', 'Varian berhasil ditambahkan!');
        } else {
            return redirect()->route('admin.optional', $idproduk)->with('error', 'Varian gagal ditambahkan!');

        }

    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:1',
        ]);


        $optional = OptionalProduk::findOrFail($id);

        $edit = $optional->update([
             'nama_optional' => $request->nama,
             'harga' => $request->harga,
             'stok' => $request->stok,
         ]);
        if ($edit) {
            return redirect()->route('admin.optional', $optional->produk_id)->with('success', 'Data berhasil diperbarui');
        } else {
            return redirect()->route('admin.optional', $optional->produk_id)->with('error', 'Data Gagal diperbarui');
        }

    }

    public function destroy($id)
    {
        $optional = OptionalProduk::findOrFail($id);
        $hapus = $optional->delete();
        if ($hapus) {
            return redirect()->route('admin.optional', $optional->produk_id)->with('success', 'Varian berhasil dihapus!');
        } else {
            return redirect()->route('admin.optional', $optional->produk_id)->with('error', 'Varian berhasil dihapus!');
        }

    }
}
