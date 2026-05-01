<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\ModelPayment;
use App\Models\ModelProduk;
use App\Models\PaymentDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // jumlah produk
        $jumlahProduk = ModelProduk::count();

        // jumlah pesanan
        $pesanan = ModelPayment::count();


        // ambil data penjualan per bulan dari database
        $dataPenjualan = ModelPayment::selectRaw('MONTH(payment_date) as bulan, SUM(total_paid) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        // buat data Januari - Desember
        $grafik = [];

        for ($i = 1; $i <= 12; $i++) {

            $grafik[] = [
                'bulan' => Carbon::create()->month($i)->locale('id')->translatedFormat('F'),
                'total' => $dataPenjualan[$i] ?? 0
            ];
        }


        // produk terlaris
        $produkTerlaris = PaymentDetail::select(
            'product_id',
            DB::raw('SUM(quantity) as total_terjual')
        )
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'jumlahProduk',
            'pesanan',
            'grafik',
            'produkTerlaris'
        ));
    }
}
