<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ModelKeranjang;
use App\Models\ModelProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function addToKeranjang(Request $request, $produk)
    {

        $produkId = $produk;

        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
            'optional_ids' => 'nullable|array',
        ]);

        $userId = Auth::id();
        $jumlah = $request->input('quantity', 1);
        $optionalIds = $request->input('optional_ids', []);

        // Cek apakah produk ada
        $produk = ModelProduk::find($produkId);

        if (!$produk) {
            return redirect()->back()
                ->with('error', 'Produk tidak ditemukan.');
        }

        // Cek apakah produk sudah ada di keranjang
        $keranjang = ModelKeranjang::where('user_id', $userId)
            ->where('produk_id', $produkId)
            ->first();

        if ($keranjang) {
            // Jika sudah ada → tambah jumlah
            $keranjang->jumlah += $jumlah;

            // update optional juga
            $keranjang->optional_ids = $optionalIds;

            $keranjang->save();
        } else {
            // Jika belum ada → insert baru
            ModelKeranjang::create([
                'user_id' => $userId,
                'produk_id' => $produkId,
                'jumlah' => $jumlah,
                'optional_ids' => $optionalIds,
            ]);
        }

        return redirect()
            ->route('keranjang.view')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Fungsi untuk melihat keranjang
    public function viewKeranjang()
    {
        $userId = Auth::id();

        $keranjang = ModelKeranjang::with('produk')
            ->where('user_id', $userId)
            ->get();

        $grandTotal = 0;

        foreach ($keranjang as $item) {
            // ambil data optional berdasarkan optional_ids
            $optionalData = \App\Models\OptionalProduk::whereIn(
                'id',
                $item->optional_ids ?? []
            )->get();

            // simpan agar bisa dipakai di blade
            $item->optional_data = $optionalData;

            // total harga optional
            $hargaOptional = $optionalData->sum('harga');

            // harga satuan final
            $item->harga_satuan = $item->produk->harga + $hargaOptional;

            // total per item
            $item->total_harga = $item->harga_satuan * $item->jumlah;

            // total keseluruhan
            $grandTotal += $item->total_harga;
        }

        return view('user.keranjang.keranjang', compact(
            'keranjang',
            'grandTotal'
        ));
    }
    public function hapusKeranjang($id)
    {
        $userId = Auth::id();
        $keranjang = ModelKeranjang::where('user_id', $userId)
            ->where('id', $id) // Menggunakan ID dari entri keranjang, bukan produk_id
            ->first();

        if ($keranjang) {
            $keranjang->delete();
            return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang.');
        }

        return redirect()->back()->with('error', 'Produk tidak ditemukan di keranjang.');
    }
    public function updateJumlah(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $keranjang = ModelKeranjang::where('id', $id)->where('user_id', Auth::id())->first();

        if (!$keranjang) {
            return response()->json(['error' => 'Item tidak ditemukan'], 404);
        }

        $keranjang->jumlah = $validated['quantity'];
        $keranjang->save();

        return response()->json(['success' => 'Jumlah produk berhasil diperbarui']);
    }
}
