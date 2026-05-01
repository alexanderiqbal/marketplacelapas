@extends('admin.master')

@section('content')
    <div class="pagetitle">
        <h1>Daftar Pesanan</h1>
    </div>

    <section class="section daftarPesanan">

        <table id="pesananTable" class="table table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($pesanan as $order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        {{-- PRODUK --}}
                        <td>
                            @foreach ($order->details as $detail)
                                <div class="mb-1">
                                    <img src="{{ asset('storage/produk/' . $detail->product->fotoproduk) }}"
                                        style="width:40px">
                                    {{ $detail->product->nama_produk }}
                                </div>
                            @endforeach
                        </td>

                        {{-- TOTAL --}}
                        <td>
                            Rp {{ number_format($order->total_paid, 0, ',', '.') }}
                        </td>

                        {{-- STATUS BAYAR --}}
                        <td>
                            <span
                                class="fw-bold 
                            {{ $order->status == 'paid' ? 'text-success' : 'text-warning' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        {{-- TANGGAL --}}
                        <td>
                            {{ \Carbon\Carbon::parse($order->payment_date)->format('d-m-Y H:i') }}
                        </td>

                        {{-- STATUS ORDER --}}
                        <td>
                            {{ ucfirst($order->status) }}
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                data-bs-target="#detail{{ $order->id }}">
                                Detail
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>


        {{-- ================= MODAL ================= --}}
        @foreach ($pesanan as $order)
            <div class="modal fade" id="detail{{ $order->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content p-3">

                        <div class="modal-header">
                            <h5>Detail Pesanan</h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            {{-- USER --}}
                            <div class="mb-4">
                                <h6>Customer</h6>
                                <strong>{{ $order->user->name }}</strong><br>
                                {{ $order->user->phone_number }}<br>
                                {{ $order->user->address }}
                            </div>

                            {{-- PRODUK --}}
                            @foreach ($order->details as $detail)
                                <div class="border-bottom pb-3 mb-3">

                                    <div class="d-flex gap-3">
                                        <img src="{{ asset('storage/produk/' . $detail->product->fotoproduk) }}"
                                            style="width:80px">

                                        <div class="flex-grow-1">

                                            <h6>{{ $detail->product->nama_produk }}</h6>

                                            {{-- OPTIONAL --}}
                                            @if ($detail->optionalDetails->count() > 0)
                                                <small class="text-muted d-block">
                                                    Varian:
                                                    @foreach ($detail->optionalDetails as $opt)
                                                        {{ $opt->optional->nama_optional }}
                                                        (+Rp {{ number_format($opt->harga, 0, ',', '.') }})
                                                        @if (!$loop->last)
                                                            ,
                                                        @endif
                                                    @endforeach
                                                </small>
                                            @endif

                                            <p class="mb-0">
                                                {{ $detail->quantity }} x
                                                Rp {{ number_format($detail->price, 0, ',', '.') }}
                                            </p>

                                        </div>

                                        <div>
                                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                        </div>
                                    </div>

                                </div>
                            @endforeach


                            {{-- TOTAL --}}
                            <div class="mt-3">
                                <p>Total:
                                    <span class="float-end fw-bold">
                                        Rp {{ number_format($order->total_paid, 0, ',', '.') }}
                                    </span>
                                </p>

                                <p>Metode:
                                    <span class="float-end">
                                        {{ ucfirst($order->payment_method) }}
                                    </span>
                                </p>

                                <p>Status:
                                    <span class="float-end">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </p>
                            </div>

                        </div>

                        <div class="modal-footer">

                            {{-- UPDATE STATUS --}}
                            @if ($order->status == 'paid')
                                <form action="{{ route('admin.status.pesanan', $order->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-success">
                                        Kirim Pesanan
                                    </button>
                                </form>
                            @endif

                        </div>

                    </div>
                </div>
            </div>
        @endforeach
        @push('scripts')
            <script>
                $(document).ready(function() {
                    let table = $('#pesananTable').DataTable({
                        language: {
                            emptyTable: "Tidak ada data produk"
                        }
                    });
                });


                const notyf = new Notyf({
                    duration: 3000,
                    position: {
                        x: 'right',
                        y: 'top'
                    },
                    dismissible: true
                });

                @if (session('success'))
                    notyf.success("{{ session('success') }}");
                @endif

                @if (session('error'))
                    notyf.error("{{ session('error') }}");
                @endif
            </script>
        @endpush
    </section>
@endsection
