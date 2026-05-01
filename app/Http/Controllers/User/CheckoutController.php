<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ModelKeranjang;
use App\Models\ModelProduk;
use App\Models\ModelPayment;
use App\Models\OptionalProduk;
use App\Models\PaymentDetail;
use App\Models\PaymentOptionalDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    // =========================
    // HALAMAN CHECKOUT
    // =========================
    public function index(Request $request)
    {
        $user = Auth::user();

        $directCheckout = $request->session()->get('directCheckout');
        $cart = [];

        if ($directCheckout) {

            $produk = ModelProduk::find($directCheckout['product_id']);

            $cart[] = [
                'jumlah' => $directCheckout['jumlah'],
                'produk' => $produk,
                'optional_ids' => $directCheckout['optional_ids'] ?? []
            ];

            $request->session()->forget('directCheckout');

        } else {

            $cart = ModelKeranjang::with('produk')
                ->where('user_id', $user->id)
                ->get();
        }

        // =========================
        // HITUNG TOTAL
        // =========================
        $totalPrice = 0;

        $productData = collect($cart)->map(function ($item) use (&$totalPrice) {

            if (is_array($item)) {
                $produk = $item['produk'];
                $jumlah = $item['jumlah'];
                $optionalIds = $item['optional_ids'] ?? [];
            } else {
                $produk = $item->produk;
                $jumlah = $item->jumlah;
                $optionalIds = $item->optional_ids ?? [];
            }

            if (!$produk) {
                return null;
            }

            $optionalData = OptionalProduk::whereIn('id', $optionalIds)->get();
            $hargaOptional = $optionalData->sum('harga');

            $hargaSatuan = $produk->harga + $hargaOptional;
            $totalItem = $hargaSatuan * $jumlah;

            $totalPrice += $totalItem;

            return [
                'id' => $produk->id,
                'image' => $produk->fotoproduk,
                'name' => $produk->nama_produk,
                'price' => $produk->harga,
                'quantity' => $jumlah,
                'total' => $totalItem,
                'optional_ids' => $optionalIds,
                'optional' => $optionalData
            ];

        })->filter()->values()->toArray();

        session([
            'productData' => $productData
        ]);

        // =========================
        // ONGKIR
        // =========================
        $namaOngkir = strtolower($user->provinsi) == 'sumatera barat'
            ? 'Sumatera Barat'
            : 'Luar Sumatera Barat';

        $shippingFee = DB::table('ongkos_kirim')
            ->where('nama_ongkir', $namaOngkir)
            ->value('ongkir') ?? 0;

        $adminFee = 2000;
        $finalTotal = $totalPrice + $shippingFee + $adminFee;

        session([
            'finalTotal' => $finalTotal
        ]);

        return view('user.checkout.checkout', compact(
            'productData',
            'totalPrice',
            'shippingFee',
            'adminFee',
            'finalTotal',
            'user'
        ));
    }

    public function directCheckout(Request $request)
    {
        // =========================
        // VALIDASI
        // =========================
        $request->validate([
            'product_id' => 'required|exists:tb_produk,id',
            'quantity' => 'required|integer|min:1',
            'optional_ids' => 'nullable|array'
        ]);

        // =========================
        // AMBIL PRODUK
        // =========================
        $produk = ModelProduk::with('optionalProduk')
            ->findOrFail($request->product_id);

        // =========================
        // FILTER OPTIONAL (ANTI MANIPULASI)
        // =========================
        $validOptionalIds = $produk->optionalProduk
            ->pluck('id')
            ->toArray();

        $selectedOptional = collect($request->optional_ids)
            ->filter(function ($id) use ($validOptionalIds) {
                return in_array($id, $validOptionalIds);
            })
            ->values()
            ->toArray();

        // =========================
        // SIMPAN KE SESSION
        // =========================
        session([
            'directCheckout' => [
                'product_id' => $produk->id,
                'jumlah' => $request->quantity,
                'optional_ids' => $selectedOptional
            ]
        ]);

        return redirect()->route('checkout');
    }

    // =========================
    // PROCESS PAYMENT
    // =========================
    public function processPayment(Request $request)
    {
        $user = Auth::user();
        $productData = session('productData');
        $finalTotal = session('finalTotal');

        if (!$productData || !$finalTotal) {
            return response()->json(['error' => 'Session checkout tidak ditemukan'], 400);
        }

        $orderId = 'ORDER-' . strtoupper(uniqid());

        DB::beginTransaction();

        try {

            $payment = ModelPayment::create([
                'user_id' => $user->id,
                'order_id' => $orderId,
                'total_paid' => $finalTotal,
                'payment_status' => 'pending',
                'status' => 'pending',
                'payment_date' => now()
            ]);

            $items = [];
            $totalItem = 0;

            foreach ($productData as $item) {

                $optionalIds = $item['optional_ids'] ?? [];
                $optionalData = OptionalProduk::whereIn('id', $optionalIds)->get();

                $hargaOptional = $optionalData->sum('harga');
                $hargaFinal = $item['price'] + $hargaOptional;
                $subtotal = $hargaFinal * $item['quantity'];

                $detail = PaymentDetail::create([
                    'payment_id' => $payment->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $hargaFinal,
                    'subtotal' => $subtotal
                ]);

                foreach ($optionalData as $opt) {
                    PaymentOptionalDetail::create([
                        'payment_detail_id' => $detail->id,
                        'optional_id' => $opt->id,
                        'qty' => $item['quantity'],
                        'harga' => $opt->harga,
                        'subtotal' => $opt->harga * $item['quantity'],
                    ]);
                }

                $items[] = [
                    'id' => $item['id'],
                    'price' => $hargaFinal,
                    'quantity' => $item['quantity'],
                    'name' => substr($item['name'], 0, 50)
                ];

                $totalItem += $subtotal;
            }

            // ONGKIR
            $namaOngkir = strtolower($user->provinsi) == 'sumatera barat'
                ? 'Sumatera Barat'
                : 'Luar Sumatera Barat';

            $shipping = DB::table('ongkos_kirim')
                ->where('nama_ongkir', $namaOngkir)
                ->value('ongkir') ?? 0;

            $admin = 2000;

            $items[] = [
                'id' => 'SHIPPING',
                'price' => $shipping,
                'quantity' => 1,
                'name' => 'Ongkos Kirim'
            ];

            $items[] = [
                'id' => 'ADMIN',
                'price' => $admin,
                'quantity' => 1,
                'name' => 'Biaya Admin'
            ];

            $grossAmount = $totalItem + $shipping + $admin;

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }

        Config::$serverKey = config('midtrans.serverKey');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            $payment->update([
                'snap_token' => $snapToken
            ]);

            return response()->json([
                'snap_token' => $snapToken
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // =========================
    // UPDATE PAYMENT
    // =========================
    public function updatePayment(Request $request)
    {
        $data = json_decode($request->getContent(), true);

        $orderId = $data['order_id'] ?? null;
        $paymentType = $data['payment_type'] ?? null;
        $transactionStatus = $data['transaction_status'] ?? null;

        $status = match ($transactionStatus) {
            'settlement' => 'paid',
            'pending' => 'pending',
            default => 'failed'
        };

        $payment = ModelPayment::with([
            'details.product',
            'details.optionalDetails.optional',
            'user'
        ])->where('order_id', $orderId)->first();

        if (!$payment) {
            return response()->json(['error' => 'Payment tidak ditemukan']);
        }

        $payment->update([
            'payment_status' => $status,
            'payment_method' => $paymentType,
            'status' => $status,
            'payment_date' => now()
        ]);

        if ($status === 'paid') {

            ModelKeranjang::where('user_id', $payment->user_id)->delete();

            $text = "";
            $total = 0;

            foreach ($payment->details as $item) {

                $text .= "🛍 " . $item->product->nama_produk . " x" . $item->quantity;

                foreach ($item->optionalDetails as $opt) {
                    $text .= "\n   • " . $opt->optional->nama_optional;
                }

                $text .= "\n";
                $total += $item->subtotal;
            }

            $message  = "📦 *PESANAN BARU*\n\n";
            $message .= "Order ID : {$payment->order_id}\n";
            $message .= "Customer : {$payment->user->name}\n";
            $message .= "Alamat   : {$payment->user->address}\n\n";
            $message .= "*Detail:*\n{$text}\n";
            $message .= "💰 Total : Rp " . number_format($total, 0, ',', '.');

            Http::withHeaders([
                'Authorization' => env('WABLAS_TOKEN'),
                'Secret' => env('WABLAS_SECRET')
            ])->post(env('WABLAS_URL'), [
                'phone' => '628116688099',
                'message' => $message
            ]);
        }

        return response()->json(['success' => true]);
    }
}
