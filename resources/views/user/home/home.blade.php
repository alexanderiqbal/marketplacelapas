@extends('user.user')

@section('content')
<section class="recommended">
    <div class="container mt-4">

        <!-- Kategori Pokok -->
        <div class="mb-4">
            <h4 class="mb-3">Kategori</h4>
            <div class="d-flex flex-wrap gap-2">
                <a href="home" class="btn btn-outline-success">Semua</a>
                <a href="#" class="btn btn-outline-success">Pakaian</a>
                <a href="#" class="btn btn-outline-success">Elektronik</a>
                <a href="#" class="btn btn-outline-success">Alat Tani</a>
                <a href="#" class="btn btn-outline-success">Makanan</a>
                <a href="#" class="btn btn-outline-success">Aksesoris</a>
                <a href="#" class="btn btn-outline-primary" id="produk-terdekat-btn" onclick="getLocation()">Produk Terdekat</a>
            </div>
        </div>

        <!-- List Produk -->
        <div class="row" id="produk-list">
            @forelse ($produk as $item)
                <div class="col-6 col-md-4 col-lg-3 mb-4" data-lat="{{ $item->latitude }}" data-lng="{{ $item->longitude }}">
                    <a href="/produk/{{ $item->id }}" class="text-decoration-none text-dark">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ asset('storage/produk/' . $item->product_img) }}" class="card-img-top" alt="{{ $item->product_img }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <h6 class="card-title mb-2" style="min-height: 40px;">{{ Str::limit($item->product_name, 50) }}</h6>
                                @if(isset($item->distance))
                                    <p class="card-text text-muted" style="font-size: 0.85rem;">Jarak: {{ number_format($item->distance, 2) }} km</p>
                                @endif
                            </div>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <strong>Rp {{ number_format($item->product_price, 0, ',', '.') }}</strong> 
                                    <span class="float-end text-muted" style="font-size: 0.85rem;">{{ $item->sales }} terjual</span>
                                </li>
                            </ul>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Produk tidak ditemukan.</div>
                </div>
            @endforelse
        </div>

    </div>
</section>

<script>
    // Fungsi untuk mengambil lokasi pengguna
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }

    // Menampilkan posisi dan mengirim ke server
    function showPosition(position) {
        let latitude = position.coords.latitude;
        let longitude = position.coords.longitude;

        // Menambahkan parameter latitude dan longitude ke URL untuk mengirim data
        window.location.href = `?latitude=${latitude}&longitude=${longitude}`;
    }

    // Menampilkan error jika lokasi tidak ditemukan
    function showError(error) {
        switch(error.code) {
            case error.PERMISSION_DENIED:
                alert("User denied the request for Geolocation.");
                break;
            case error.POSITION_UNAVAILABLE:
                alert("Location information is unavailable.");
                break;
            case error.TIMEOUT:
                alert("The request to get user location timed out.");
                break;
            case error.UNKNOWN_ERROR:
                alert("An unknown error occurred.");
                break;
        }
    }
</script>
@endsection
