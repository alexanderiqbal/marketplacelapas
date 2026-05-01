@extends('header')

@section('content')
    <section class="cart container promo-hero bg-white p-4 rounded shadow">

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table cart-table mt-3">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @if ($keranjang && count($keranjang) > 0)
                    @foreach ($keranjang as $item)
                        <tr>

                            {{-- PRODUK --}}
                            <td>
                                <div class="product-info d-flex align-items-center">

                                    <img src="{{ asset('storage/produk/' . $item->produk->fotoproduk) }}"
                                        alt="{{ $item->produk->nama_produk }}" class="product-image"
                                        style="width: 50px; height: 50px; border-radius: 5px; margin-right: 10px;" />

                                    <div class="product-details">

                                        <p class="mb-0 fw-semibold">
                                            {{ $item->produk->nama_produk }}
                                        </p>

                                        {{-- OPTIONAL PRODUK --}}
                                        @if ($item->optional_data->count() > 0)
                                            <small class="text-muted">
                                                Varian:

                                                @foreach ($item->optional_data as $optional)
                                                    {{ $optional->nama_optional }}
                                                    (+Rp {{ number_format($optional->harga, 0, ',', '.') }})
                                                    @if (!$loop->last)
                                                        ,
                                                    @endif
                                                @endforeach
                                            </small>
                                        @endif

                                    </div>
                                </div>
                            </td>

                            {{-- HARGA SATUAN --}}
                            <td>
                                <p class="price" data-price="{{ $item->harga_satuan }}">
                                    Rp.
                                    {{ number_format($item->harga_satuan, 0, ',', '.') }}
                                </p>
                            </td>

                            {{-- JUMLAH --}}
                            <td>
                                <div class="quantity d-flex align-items-center">
                                    <input type="number" class="form-control mx-1 quantity-input"
                                        value="{{ $item->jumlah }}" min="1" data-id="{{ $item->id }}"
                                        style="width: 60px" />
                                </div>
                            </td>

                            {{-- TOTAL HARGA --}}
                            <td class="total-price" data-id="{{ $item->id }}">
                                Rp.
                                {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>

                            {{-- HAPUS --}}
                            <td>
                                <form action="{{ route('keranjang.hapus', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="text-center">
                            Keranjang Anda kosong.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

        {{-- TOTAL KESELURUHAN --}}
        <div class="cart-footer d-flex justify-content-between align-items-center mt-4">
            <p class="ms-auto">
                Total Produk:

                <span class="total-overall fw-bold text-success" style="padding-right: 10px">
                    Rp.
                    {{ number_format($grandTotal, 0, ',', '.') }}
                </span>
            </p>
        </div>

        {{-- CHECKOUT --}}
        <div class="text-end">
            <a href="{{ route('checkout') }}" class="btn btn-success">
                Checkout
            </a>
        </div>

    </section>


    <script>
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('input', function() {

                const quantity = parseInt(this.value);

                if (isNaN(quantity) || quantity < 1) {
                    alert('Jumlah harus lebih dari 0.');
                    this.value = 1;
                    return;
                }

                const productId = this.dataset.id;

                const price = parseFloat(
                    this.closest('tr')
                    .querySelector('.price')
                    .dataset.price
                );

                const totalPriceCell = this.closest('tr')
                    .querySelector('.total-price');

                const totalPrice = quantity * price;

                totalPriceCell.textContent =
                    'Rp. ' + totalPrice.toLocaleString('id-ID');

                updateOverallTotal();

                fetch(`/keranjang/update/${productId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        quantity
                    })
                }).then(response => {
                    if (!response.ok) {
                        alert(
                            'Terjadi kesalahan saat memperbarui jumlah produk.'
                        );
                    }
                });

            });
        });


        function updateOverallTotal() {
            let overallTotal = 0;

            document.querySelectorAll('.total-price').forEach(cell => {

                const total = parseFloat(
                    cell.textContent
                    .replace(/[^\d]/g, '')
                );

                if (!isNaN(total)) {
                    overallTotal += total;
                }
            });

            document.querySelector('.total-overall').textContent =
                'Rp. ' + overallTotal.toLocaleString('id-ID');
        }
    </script>
@endsection
