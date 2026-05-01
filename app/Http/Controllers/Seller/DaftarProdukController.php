<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\KategoriProduk;
use App\Models\ModelProduk;
use App\Models\Produk;
use Illuminate\Http\Request;

class DaftarProdukController extends Controller
{
    public function index()
    {
        // Ambil semua produk berdasarkan id_user yang sesuai (jika seller login)
        $produk = ModelProduk::all();
        $kategori = KategoriProduk::all();

        return view('admin.daftarProduk', compact('produk', 'kategori'));
    }
}
