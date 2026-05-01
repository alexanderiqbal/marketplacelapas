@extends('header')

@section('content')

    <style>
        body {
            background-color: #f5f5f5;
        }

        .product-details {
            padding: 20px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            max-width: 1100px;
            margin: 30px auto;
        }

        .product-info {
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

        .product-image {
            width: 350px;
            max-width: 100%;
            border-radius: 12px;
            object-fit: cover;
        }

        .product-text {
            flex: 1;
        }

        .product-text h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #222;
        }

        .ratings {
            margin-bottom: 15px;
        }

        .review-count {
            color: #666;
            font-size: 15px;
        }

        .price {
            margin-bottom: 18px;
        }

        .price p {
            font-size: 28px;
            font-weight: bold;
            color: #4caf50;
            margin: 0;
        }

        .quantity {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .quantity label {
            font-weight: 600;
        }

        .quantity input {
            width: 70px;
            padding: 8px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .stock {
            color: #666;
            font-size: 14px;
        }

        /* OPTIONAL PRODUK */

        .optional-section {
            margin-top: 25px;
            padding: 20px;
            background: #fafafa;
            border: 1px solid #e5e5e5;
            border-radius: 12px;
        }

        .optional-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 18px;
            color: #222;
        }

        .optional-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .optional-item {
            display: block;
            padding: 14px 16px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .optional-item:hover {
            border-color: #4caf50;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .optional-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .optional-checkbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .optional-info {
            display: flex;
            flex-direction: column;
        }

        .optional-name {
            font-size: 15px;
            font-weight: 600;
            color: #222;
        }

        .optional-price {
            font-size: 14px;
            color: #4caf50;
            font-weight: 600;
            margin-top: 4px;
        }

        /* BUTTON */

        .actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .add-to-cart,
        .buy-now {
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .add-to-cart {
            background: #ffa500;
            color: #fff;
        }

        .add-to-cart:hover {
            opacity: 0.9;
        }

        .buy-now {
            background: #dc3545;
            color: #fff;
        }

        .buy-now:hover {
            opacity: 0.9;
        }

        .product-description {
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid #eee;
        }

        .product-description h2 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .product-description p {
            color: #555;
            line-height: 1.7;
        }

        @media (max-width: 768px) {
            .product-info {
                flex-direction: column;
            }

            .product-image {
                width: 100%;
            }

            .actions {
                flex-direction: column;
            }

            .actions form {
                width: 100%;
            }

            .add-to-cart,
            .buy-now {
                width: 100%;
            }
        }
    </style>

    <section class="container-fluid px-4 px-md-5 promo-hero">
        <div class="product-details">

            <div class="product-info">

                <img src="{{ asset('storage/produk/' . $produk->fotoproduk) }}" alt="{{ $produk->nama_produk }}"
                    class="product-image" />

                <div class="product-text">

                    <h1>{{ $produk->nama_produk }}</h1>

                    <div class="ratings">
                        <span class="review-count">
                            {{ $produk->penjualan }} Terjual
                        </span>
                    </div>

                    <div class="price">
                        <p id="product-price">
                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="quantity">
                        <label for="quantity">Jumlah:</label>

                        <input type="number" id="quantity" value="1" min="1" max="{{ $produk->stok }}">

                        <span class="stock">
                            Sisa {{ $produk->stok }}
                        </span>
                    </div>

                    {{-- OPTIONAL PRODUK --}}
                    @if ($produk->optionalProduk->count() > 0)
                        <div class="optional-section">
                            <h2 class="optional-title">
                                Varian
                            </h2>

                            <div class="optional-list">
                                @foreach ($produk->optionalProduk as $optional)
                                    <label class="optional-item" for="optional{{ $optional->id }}">
                                        <div class="optional-left">

                                            <input type="checkbox" class="optional-checkbox"
                                                id="optional{{ $optional->id }}" value="{{ $optional->id }}"
                                                data-harga="{{ $optional->harga }}">

                                            <div class="optional-info">
                                                <span class="optional-name">
                                                    {{ $optional->nama_optional }}
                                                </span>

                                                <span class="optional-price">
                                                    + Rp {{ number_format($optional->harga, 0, ',', '.') }}
                                                </span>
                                            </div>

                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="actions">

                        {{-- FORM KERANJANG --}}
                        <form action="{{ route('keranjang.tambah', $produk->id) }}" method="POST">
                            @csrf

                            <input type="hidden" name="quantity" id="quantity-cart" value="1">

                            <div id="optional-cart-container"></div>

                            <button type="submit" class="add-to-cart">
                                Masukkan Ke Keranjang
                            </button>
                        </form>

                        {{-- FORM BELI SEKARANG --}}
                        <form action="{{ route('checkout.direct') }}" method="POST">
                            @csrf

                            <input type="hidden" name="product_id" value="{{ $produk->id }}">

                            <input type="hidden" name="quantity" id="quantity-buy" value="1">

                            <div id="optional-buy-container"></div>

                            <button type="submit" class="buy-now">
                                Beli Sekarang
                            </button>
                        </form>

                    </div>

                </div>
            </div>

            <div class="product-description">
                <h2>Deskripsi Produk</h2>
                <p>{{ $produk->deskripsi }}</p>
            </div>

        </div>
    </section>

    <script>
        const quantityInput = document.getElementById('quantity');
        const checkboxes = document.querySelectorAll('.optional-checkbox');

        const cartContainer = document.getElementById('optional-cart-container');
        const buyContainer = document.getElementById('optional-buy-container');

        // harga dasar produk
        const basePrice = {{ $produk->harga }};

        // elemen harga utama
        const priceElement = document.getElementById('product-price');

        // update quantity
        quantityInput.addEventListener('input', function() {
            const qty = parseInt(this.value) || 1;

            document.getElementById('quantity-cart').value = qty;
            document.getElementById('quantity-buy').value = qty;

            updateTotalPrice();
        });

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }

        function updateOptionalInputs() {
            cartContainer.innerHTML = '';
            buyContainer.innerHTML = '';

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    let cartInput = document.createElement('input');
                    cartInput.type = 'hidden';
                    cartInput.name = 'optional_ids[]';
                    cartInput.value = cb.value;
                    cartContainer.appendChild(cartInput);

                    let buyInput = document.createElement('input');
                    buyInput.type = 'hidden';
                    buyInput.name = 'optional_ids[]';
                    buyInput.value = cb.value;
                    buyContainer.appendChild(buyInput);
                }
            });

            updateTotalPrice();
        }

        function updateTotalPrice() {
            let totalOptional = 0;
            let qty = parseInt(quantityInput.value) || 1;

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    totalOptional += parseInt(cb.dataset.harga);
                }
            });

            let totalHarga = (basePrice + totalOptional) * qty;

            priceElement.innerHTML = 'Rp ' + formatRupiah(totalHarga);
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateOptionalInputs);
        });

        // jalankan saat pertama load
        updateTotalPrice();
    </script>

@endsection
