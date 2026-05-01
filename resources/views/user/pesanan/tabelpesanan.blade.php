<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Nama Produk</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pesanan as $order)
                @if ($order->payment_status == $statusBayar && $order->status == $statusOrder)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <img src="{{ asset('storage/produk/' . $order->details->first()->product->fotoproduk) }}"
                                style="width:80px">
                        </td>

                        <td>
                            @foreach ($order->details as $detail)
                                {{ $detail->product->nama_produk }} <br>
                            @endforeach
                        </td>

                        <td>
                            Rp {{ number_format($order->total_paid, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ ucfirst($order->status) }}
                        </td>

                        <td>
                            <button class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#detail{{ $order->id }}">
                                Detail
                            </button>
                        </td>
                    </tr>
                @endif
            @empty
                <tr>
                    <td colspan="6">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
