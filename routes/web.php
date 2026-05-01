<?php

use App\Http\Controllers\AIChatController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\LandingpageController;
use App\Http\Controllers\Seller\DashboardController;
use App\Http\Controllers\TrackingPacketController;
use App\Http\Controllers\User\DetailProdukController;
use App\Http\Controllers\Seller\DaftarPesananController;
use App\Http\Controllers\Seller\DaftarProdukController;
use App\Http\Controllers\Seller\EditProdukController;
use App\Http\Controllers\Seller\ProdukController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\KeranjangController;
use App\Http\Controllers\User\MetodePembayaranController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\PesananController;
use App\Http\Controllers\User\ProfileUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Seller\KategoriController;
use App\Http\Controllers\Seller\OngkosKirimController;
use App\Http\Controllers\Seller\OptionalProdukController;

Route::get('/', [LandingpageController::class, 'index'])
    ->name('landingpage');

Route::get('/produk', [LandingpageController::class, 'produk'])
    ->name('produk');

Route::get('/about', [LandingpageController::class, 'about'])
    ->name('about');

Route::get('/produk/{id}', [DetailProdukController::class, 'show'])->name('produk.show');

Route::post('/midtrans/callback', [CheckoutController::class, 'midtransCallback']);

Route::post('/checkout/update-payment', [CheckoutController::class, 'updatePayment'])
    ->name('checkout.updatePayment');


Route::get('/kirim-wa/{order_id}', [CheckoutController::class, 'kirimWA']);

// Rute untuk login dan register (hanya untuk guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    // Bagian Seller
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/daftar-produk', [DaftarProdukController::class, 'index'])->name('admin.daftarProduk');
    Route::post('/store-produk', [ProdukController::class, 'store'])->name('admin.storeProduk');
    Route::put('/update-produk/{id}', [EditProdukController::class, 'update'])->name('admin.updateProduk');
    Route::delete('/delete-produk/{id}', [EditProdukController::class, 'destroy'])->name('admin.deleteProduk');


    Route::get('/varian/{id}', [OptionalProdukController::class, 'index'])->name('admin.optional');
    Route::post('/simpanvarian/{id}', [OptionalProdukController::class, 'store'])->name('admin.simpanoptional');
    Route::put('/update-varian/{id}', [OptionalProdukController::class, 'update'])->name('admin.updateoptional');
    Route::delete('/delete-varian/{id}', [OptionalProdukController::class, 'destroy'])->name('admin.deleteoptional');

    Route::get('/daftar-pesanan', [DaftarPesananController::class, 'index'])->name('admin.daftarPesanan');
    Route::post('/update-status/{id}', [DaftarPesananController::class, 'updateStatus'])->name('admin.status.pesanan');

    Route::get('/ongkoskirim', [OngkosKirimController::class, 'index'])->name('admin.ongkir');
    Route::put('/update-ongkir/{id}', [OngkosKirimController::class, 'edit'])->name('admin.editongkir');


    Route::get('/kategori', [KategoriController::class, 'index'])->name('admin.kategori');
    Route::post('/simpankategori', [KategoriController::class, 'simpan'])->name('admin.simpankategori');
    Route::put('/update-kategori/{id}', [KategoriController::class, 'edit'])->name('admin.editkategori');
    Route::delete('/delete-kategori/{id}', [KategoriController::class, 'hapus'])->name('admin.hapuskategori');

});


Route::middleware(['auth', 'role:customer'])->group(function () {

    // =====================
    // KERANJANG
    // =====================
    Route::post('/keranjang/tambah/{produk}', [KeranjangController::class, 'addToKeranjang'])->name('keranjang.tambah');
    Route::get('/keranjang', [KeranjangController::class, 'viewKeranjang'])->name('keranjang.view');
    Route::delete('/keranjang/hapus/{id}', [KeranjangController::class, 'hapusKeranjang'])->name('keranjang.hapus');
    Route::post('/keranjang/update/{id}', [KeranjangController::class, 'updateJumlah'])->name('keranjang.update');

    // =====================
    // CHECKOUT
    // =====================
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/direct', [CheckoutController::class, 'directCheckout'])->name('checkout.direct');
    Route::post('/checkout/payment', [CheckoutController::class,'processPayment'])->name('checkout.payment');

    // =====================
    // PAYMENT
    // =====================
    Route::get('/payment/{id}', [PaymentController::class, 'payment'])->name('payment.show');
    Route::put('/payment/status/{payment}', [PaymentController::class, 'updatePaymentStatus'])->name('payment.update');

    // =====================
    // PESANAN
    // =====================
    Route::get('/user/pesanan', [PesananController::class, 'index'])->name('user.pesanan');
    Route::post('/update-payment-status/{orderId}', [PesananController::class, 'updatePaymentStatus'])->name('pesanan.updatePayment');
    Route::post('/update-package/{id}', [PesananController::class, 'updatePackage'])->name('pesanan.updatePackage');

    // =====================
    // TRACKING
    // =====================
    Route::get('/user/tracking', [TrackingPacketController::class, 'index'])->name('user.tracking');

    // =====================
    // PROFILE
    // =====================
    Route::get('/profileUser', [ProfileUserController::class, 'showProfile'])->name('user.profile');
    Route::put('/profileUser/update', [ProfileUserController::class, 'updateProfile'])->name('user.profile.update');

});


// Rute untuk logout (hanya untuk pengguna yang sudah login)
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

require __DIR__ . '/auth.php';
