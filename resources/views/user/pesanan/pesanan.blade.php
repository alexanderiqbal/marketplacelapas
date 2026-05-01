@extends('header')

@section('content')
    <div class="container promo-hero">
        <h3 class="mb-3 text-black">Pesanan Saya</h3>

        <ul class="nav nav-tabs">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#pending">Pending</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#dikemas">Dikemas</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#dikirim">Dikirim</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#selesai">Selesai</button>
            </li>
        </ul>

        <div class="tab-content mt-3">

            {{-- ===================== PENDING ===================== --}}
            <div class="tab-pane fade show active" id="pending">
                @include('user.pesanan.tabelpesanan', [
                    'statusBayar' => 'pending',
                    'statusOrder' => 'pending',
                ])
            </div>

            {{-- ===================== DIKEMAS ===================== --}}
            <div class="tab-pane fade" id="dikemas">
                @include('user.pesanan.tabelpesanan', ['statusBayar' => 'paid', 'statusOrder' => 'paid'])
            </div>

            {{-- ===================== DIKIRIM ===================== --}}
            <div class="tab-pane fade" id="dikirim">
                @include('user.pesanan.tabelpesanan', [
                    'statusBayar' => 'paid',
                    'statusOrder' => 'terkirim',
                ])
            </div>

            {{-- ===================== SELESAI ===================== --}}
            <div class="tab-pane fade" id="selesai">
                @include('user.pesanan.tabelpesanan', [
                    'statusBayar' => 'paid',
                    'statusOrder' => 'diterima',
                ])
            </div>

        </div>
    </div>


    {{-- ===================== MODAL DETAIL ===================== --}}
    @foreach ($pesanan as $order)
        <div class="modal fade" id="detail{{ $order->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content p-3">

                    <div class="modal-header">
                        <h5>Detail Pesanan</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        {{-- LIST PRODUK --}}
                        @foreach ($order->details as $detail)
                            <div class="mb-4 border-bottom pb-3">

                                <div class="d-flex gap-3">
                                    <img src="{{ asset('storage/produk/' . $detail->product->fotoproduk) }}"
                                        style="width:100px">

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


                        {{-- RINGKASAN --}}
                        <div class="mt-3">
                            <p>Total Bayar:
                                <span class="float-end fw-bold">
                                    Rp {{ number_format($order->total_paid, 0, ',', '.') }}
                                </span>
                            </p>

                            <p>Metode:
                                <span class="float-end">
                                    {{ ucfirst($order->payment_method) }}
                                </span>
                            </p>


                        </div>

                    </div>

                    <div class="modal-footer">

                        {{-- tombol diterima --}}
                        @if ($order->status == 'terkirim')
                            <form action="{{ route('pesanan.updatePackage', $order->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-warning">Pesanan Diterima</button>
                            </form>
                        @endif

                        {{-- bayar ulang --}}
                        @if ($order->payment_status == 'pending')
                            <button class="btn btn-success">Bayar Sekarang</button>
                        @endif

                    </div>

                </div>
            </div>
        </div>
    @endforeach
@endsection
