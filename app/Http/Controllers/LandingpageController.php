<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use App\Models\ModelProduk;
use Illuminate\Http\Request;

class LandingpageController extends Controller
{
    public function index()
    {
        $produk = ModelProduk::all();

        $kategori = KategoriProduk::all();


        return view('landingpage', compact('produk', 'kategori'));
    }

    public function produk(Request $request)
    {

        $query = ModelProduk::with('relasiKategori');

        // Search berdasarkan nama produk
        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $produk = $query->latest()->get();

        $kategori = KategoriProduk::all();

        return view('produk', compact('produk', 'kategori'));

    }

    public function about()
    {
        return view('about');
    }
}
