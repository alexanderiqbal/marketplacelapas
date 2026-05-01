@extends('header')

@section('content')
    <section class="promo-hero">

        <div id="promoCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">

            <div class="carousel-inner">

                <div class="carousel-item active">
                    <img src="{{ asset('assets/img/petani1.png') }}" class="d-block w-100 promo-bg-img">
                </div>

                <div class="carousel-item">
                    <img src="{{ asset('assets/img/petani2.png') }}" class="d-block w-100 promo-bg-img">
                </div>

                <div class="carousel-item">
                    <img src="{{ asset('assets/img/petani3.png') }}" class="d-block w-100 promo-bg-img">
                </div>

            </div>

            <!-- Teks di atas carousel -->
            <div class="promo-overlay">
                <div class="container">
                    <div class="promo-text">

                        <h1 class="fw-bold text-white mb-3">
                            Selamat Datang di <span class="text-warning">WebLapas</span>
                        </h1>

                        <p class="lead text-white mb-4">
                            Website ini merupakan media resmi Lapas Kelas IIB Tanjung Pati yang menghadirkan
                            berbagai produk kerajinan hasil karya warga binaan. Setiap produk dibuat
                            melalui program pembinaan keterampilan sebagai upaya membangun kemandirian,
                            kreativitas, dan kesiapan warga binaan untuk kembali berkontribusi di tengah
                            masyarakat.
                        </p>

                        <div class="d-flex flex-column flex-sm-row gap-3">
                            <a href="#produk" class="btn btn-primary btn-lg px-4">Lihat Produk</a>
                            @guest

                                <a class="btn btn-outline-light btn-lg px-4" href="{{ route('login') }}">Login /
                                    Register</a>
                            @endguest
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </section>


    <!-- Features Section -->
    <section id="produk" class="container my-5">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Produk Terbaru</h4>
            <a href="{{ route('produk') }}" class="text-success text-decoration-none">Lihat semua</a>
        </div>

        <div class="row g-3">

            @forelse ($produk as $item)
                <div class="col-6 col-md-4">
                    <div class="card h-100 border-0 shadow-sm">

                        <img src="{{ asset('storage/produk/' . $item->fotoproduk) }}" class="card-img-top"
                            style="height:180px;object-fit:cover;">

                        <div class="card-body p-2">
                            <div class="small fw-semibold text-truncate">
                                {{ $item->nama_produk }}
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
                    Belum ada produk.
                </div>
            @endforelse

        </div>
    </section>



    <div class="section" id="about">
        <img src="{{ asset('assets/img/logolempas.png') }}" alt="Petani bekerja di ladang" />
        <div class="text-content">
            <h2>Lembaga Pemasyarakatan Kelas IIB</h2>
            <p>
                <strong>Lembaga Pemasyarakatan Kelas IIB Tanjung Pati</strong> merupakan unit pelaksana teknis di bidang
                pemasyarakatan
                yang bertugas melaksanakan pembinaan terhadap warga binaan agar mampu memperbaiki diri, meningkatkan
                keterampilan,
                serta siap kembali berperan secara positif di tengah masyarakat. Pembinaan dilaksanakan melalui berbagai
                program
                kepribadian, kemandirian, dan pelatihan kerja yang berorientasi pada pembentukan sikap, disiplin, dan
                tanggung jawab.
            </p>
            <p>
                Melalui pengembangan kegiatan produktif dan keterampilan kerja, Lapas Kelas IIB Tanjung Pati mendorong
                warga binaan
                untuk menghasilkan karya yang bernilai guna dan bernilai ekonomi. Website ini dihadirkan sebagai sarana
                informasi
                dan promosi hasil karya warga binaan, sekaligus sebagai wujud transparansi serta komitmen lembaga dalam
                mendukung
                proses pembinaan yang berkelanjutan, humanis, dan berorientasi pada reintegrasi sosial.
            </p>
        </div>
    </div>
@endsection
