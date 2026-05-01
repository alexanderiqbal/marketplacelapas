@extends('header')

@section('content')
    <!-- Produk Section -->
    <section id="produk" class="container-fluid px-4 px-md-5 promo-hero">

        <!-- Judul -->
        <div class="mb-4">
            <h4 class="fw-bold mb-3">Produk Terbaru</h4>

            <!-- Form Search TANPA BUTTON -->
            <form action="{{ route('produk') }}" method="GET" id="formSearch">
                <div class="row g-2">

                    <div class="col-md-6">
                        <input type="text" name="search" id="search" class="form-control" placeholder="Cari produk..."
                            value="{{ request('search') }}">
                    </div>

                    @if (request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif

                </div>
            </form>
        </div>

        <div class="mb-4">
            <div class="d-flex flex-wrap gap-2">

                <!-- Semua -->
                <a href="{{ route('produk', ['search' => request('search')]) }}"
                    class="btn {{ request('kategori') ? 'btn-outline-primary' : 'btn-primary' }}">
                    Semua
                </a>

                <!-- List kategori -->
                @foreach ($kategori as $kat)
                    <a href="{{ route('produk', [
                        'kategori' => $kat->id,
                        'search' => request('search'),
                    ]) }}"
                        class="btn {{ request('kategori') == $kat->id ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ $kat->nama_kategori }}
                    </a>
                @endforeach

            </div>
        </div>

        <!-- Produk -->
        <div class="row g-3">
            @forelse ($produk as $item)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">

                        <img src="{{ asset('storage/produk/' . $item->fotoproduk) }}" class="card-img-top"
                            style="height:180px; object-fit:cover;">

                        <div class="card-body p-2">

                            <div class="small fw-semibold text-truncate">
                                {{ $item->nama_produk }}
                            </div>

                            <div class="text-muted small">
                                {{ $item->relasiKategori->nama_kategori ?? 'Tidak ada Kategori' }}
                            </div>

                            <div class="text-primary fw-bold mt-1">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </div>

                            <a href="{{ route('produk.show', $item->id) }}"
                                class="btn btn-sm btn-outline-primary w-100 mt-2">
                                Lihat Detail
                            </a>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">
                    Produk tidak ditemukan.
                </div>
            @endforelse
        </div>

    </section>

    <!-- JavaScript Auto Submit Search -->
    <script>
        let timer;

        document.getElementById('search').addEventListener('keyup', function() {
            clearTimeout(timer);

            timer = setTimeout(() => {
                document.getElementById('formSearch').submit();
            }, 500);
        });
    </script>
@endsection
