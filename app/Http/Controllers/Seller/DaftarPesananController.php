<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\ModelPayment;
use App\Models\ModelProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DaftarPesananController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ambil pesanan + relasi lengkap
        $pesanan = ModelPayment::with([
            'details.product',
            'details.optionalDetails.optional' // kalau mau tampil optional
        ])
        ->orderBy('created_at', 'desc')
        ->get();

        return view('admin.daftarPesanan', compact('pesanan', 'user'));
    }

    public function updateStatus($id)
    {
        DB::beginTransaction();

        try {

            $pesanan = ModelPayment::with('details.product')->findOrFail($id);

            // hanya bisa diproses kalau sudah dibayar
            if ($pesanan->status !== 'paid') {
                return redirect()
                    ->back()
                    ->with('error', 'Pesanan belum dibayar / sudah diproses.');
            }

            // update status
            $pesanan->status = 'terkirim';
            $pesanan->save();

            // update stok & penjualan
            foreach ($pesanan->details as $detail) {

                $product = $detail->product;

                if ($product) {

                    // validasi stok (optional tapi penting)
                    if ($product->stok < $detail->quantity) {
                        throw new \Exception("Stok produk {$product->nama_produk} tidak cukup");
                    }

                    $product->stok -= $detail->quantity;
                    $product->penjualan += $detail->quantity;
                    $product->save();
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.daftarPesanan')
                ->with('success', 'Pesanan berhasil dikirim.');

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }
}
