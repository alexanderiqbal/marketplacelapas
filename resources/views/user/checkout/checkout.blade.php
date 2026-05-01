@extends('header')

@section('content')

    <section class="container promo-hero">
        <div class="card shadow">
            <div class="card-body">

                <h4 class="mb-4">Checkout</h4>

                {{-- =========================
            ALAMAT
            ========================= --}}
                <h5>
                    Alamat Pengiriman
                    @if ($user->address)
                        <a href="{{ url('/profileUser') }}" class="btn btn-sm btn-primary float-end">
                            Edit Alamat
                        </a>
                    @else
                        <a href="{{ url('/profileUser') }}" class="btn btn-sm btn-primary float-end">
                            Tambah Alamat
                        </a>
                    @endif
                </h5>

                <div class="mb-4">
                    @if ($user->address)
                        <p>
                            {{ $user->address }} <br>
                            {{ $user->provinsi }}
                        </p>
                    @else
                        <p class="text-danger">Alamat belum ditambahkan!</p>
                    @endif
                    <hr>
                </div>

                {{-- =========================
            LIST PRODUK
            ========================= --}}
                @if (!empty($productData) && count($productData) > 0)
                    @foreach ($productData as $item)
                        <div class="row mb-4 align-items-center">

                            {{-- IMAGE --}}
                            <div class="col-md-2">
                                <img src="{{ asset('storage/produk/' . $item['image']) }}" class="img-fluid rounded">
                            </div>

                            {{-- INFO --}}
                            <div class="col-md-6">
                                <h6>{{ $item['name'] }}</h6>

                                {{-- OPTIONAL --}}
                                @if (!empty($item['optional']))
                                    <small class="text-muted d-block">
                                        Varian:
                                        @foreach ($item['optional'] as $opt)
                                            {{ $opt->nama_optional }}
                                            (+Rp {{ number_format($opt->harga, 0, ',', '.') }})
                                            @if (!$loop->last)
                                                ,
                                            @endif
                                        @endforeach
                                    </small>
                                @endif

                                <p class="mb-0">
                                    {{ $item['quantity'] }} x
                                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </p>
                            </div>

                            {{-- TOTAL --}}
                            <div class="col-md-4 text-end">
                                <strong>
                                    Rp {{ number_format($item['total'], 0, ',', '.') }}
                                </strong>
                            </div>

                        </div>

                        <hr>
                    @endforeach
                @else
                    <p class="text-center">Keranjang kosong</p>
                @endif


                {{-- =========================
            RINGKASAN
            ========================= --}}
                @if (!empty($productData) && count($productData) > 0)
                    <h5 class="mt-4">Ringkasan Belanja</h5>

                    <div class="mb-4">

                        <p>
                            Total Harga Barang
                            <span class="float-end">
                                Rp {{ number_format($totalPrice, 0, ',', '.') }}
                            </span>
                        </p>

                        <p>
                            Ongkos Kirim
                            <span class="float-end">
                                Rp {{ number_format($shippingFee, 0, ',', '.') }}
                            </span>
                        </p>

                        <p>
                            Biaya Admin
                            <span class="float-end">
                                Rp {{ number_format($adminFee, 0, ',', '.') }}
                            </span>
                        </p>

                        <hr>

                        <h5>
                            Total Bayar
                            <span class="float-end text-success">
                                Rp {{ number_format($finalTotal, 0, ',', '.') }}
                            </span>
                        </h5>

                    </div>
                @endif


                {{-- =========================
            BUTTON BAYAR
            ========================= --}}
                <div class="text-end">
                    @if (!empty($productData) && count($productData) > 0 && $user->address)
                        <button id="pay-button" class="btn btn-success">
                            Bayar Sekarang
                        </button>
                    @else
                        <button class="btn btn-secondary disabled">
                            Bayar Sekarang
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </section>


    {{-- =========================
MIDTRANS
========================= --}}
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.clientKey') }}">
    </script>

    <script>
        document.getElementById('pay-button')?.addEventListener('click', function() {

            fetch("{{ route('checkout.payment') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    }
                })
                .then(async res => {
                    const text = await res.text();
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error("Server Error:", text);
                        alert("Terjadi error di server.");
                    }
                })
                .then(data => {

                    if (!data) return;

                    if (data.error) {
                        alert(data.error);
                        return;
                    }

                    snap.pay(data.snap_token, {

                        onSuccess: function(result) {

                            fetch("{{ route('checkout.updatePayment') }}", {
                                    method: "POST",
                                    headers: {
                                        "Content-Type": "application/json",
                                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                    },
                                    body: JSON.stringify(result)
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.success) {
                                        alert("Pembayaran berhasil!");
                                        window.location.href = "/user/pesanan";
                                    } else {
                                        alert("Gagal memperbarui pembayaran");
                                    }
                                })
                                .catch(err => {
                                    console.error(err);
                                    alert("Terjadi kesalahan sistem");
                                });

                        },

                        onPending: function() {
                            alert("Menunggu pembayaran");
                        },

                        onError: function() {
                            alert("Pembayaran gagal");
                        }

                    });

                });

        });
    </script>

@endsection
