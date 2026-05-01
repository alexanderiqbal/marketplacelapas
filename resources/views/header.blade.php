<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lapas Kelas IIB Tj. Pati</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/utama.css') }}">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/logolempas.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* =========================
           GLOBAL LAYOUT
        ========================== */

        html,
        body {
            height: 100%;
            margin: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        /* =========================
           HERO / PROMO
        ========================== */

        .promo-hero {
            position: relative;
            margin-top: 70px;
            padding-bottom: 80px;
        }

        #promoCarousel .carousel-item {
            height: 75vh;
        }

        #promoCarousel .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .promo-bg-img {
            height: 75vh;
            object-fit: cover;
        }

        .promo-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .60);
            display: flex;
            align-items: center;
            z-index: 10;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            z-index: 5;
        }

        .hero-box {
            background: white;
            padding: 40px;
            max-width: 520px;
            margin-left: 80px;
        }

        .promo-text {
            max-width: 650px;
        }

        .promo-carousel-img {
            width: 100%;
            max-width: 400px;
            height: 300px;
            object-fit: contain;
        }
    </style>
</head>

<body>

    <!-- =========================
         NAVBAR
    ========================== -->

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top" style="opacity: 80%;">

        <a class="navbar-brand d-flex align-items-center" href="{{ route('landingpage') }}">

            <img src="{{ asset('assets/img/logolempas.png') }}" width="30" class="ms-4">

            <span class="logo-black fw-bold ms-1">
                Lapas Kelas IIB Tj. Pati
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-between" id="navbarContent">

            <!-- Menu Tengah -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('landingpage') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('produk') }}">
                        Produk
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">
                        Tentang
                    </a>
                </li>
            </ul>

            <!-- Guest -->
            @guest
                <div class="d-flex ms-3">
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-4">
                        Login / Register
                    </a>
                </div>
            @endguest

            <!-- Auth -->
            @auth

                <!-- Cart -->
                <a href="{{ url('keranjang') }}" class="btn btn-light">

                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        class="bi bi-cart" viewBox="0 0 16 16">

                        <path
                            d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5z" />

                        <path d="M5.5 12a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm7 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2z" />
                    </svg>
                </a>

                <!-- User Dropdown -->
                <div class="dropdown me-4">
                    <div class="d-flex align-items-center gap-2" data-bs-toggle="dropdown" style="cursor: pointer;">

                        <span class="fw-semibold text-dark">
                            {{ Auth::user()->name }}
                        </span>
                    </div>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('user.profile') }}">
                                Akun Saya
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('user.pesanan') }}">
                                Pesanan Saya
                            </a>
                        </li>

                        <li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>

                            <a class="dropdown-item" href="#"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>

            @endauth

        </div>
    </nav>

    <!-- =========================
         MAIN CONTENT
    ========================== -->

    <main>
        @yield('content')
    </main>

    <!-- =========================
         FOOTER
    ========================== -->

    @include('footer')

    <!-- =========================
         SCRIPTS
    ========================== -->

    <!-- Tidio Chat -->
    <script src="//code.tidio.co/ltcssucafgxpavozalcu8ep5qyxmqiw0.js" async></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Auto Fill Tidio User -->
    <script>
        document.addEventListener("tidioChat-ready", function() {
            if (typeof tidioChatApi !== "undefined") {
                tidioChatApi.setVisitorData({
                    name: "{{ Auth::check() ? Auth::user()->name : 'Guest' }}",
                    email: "{{ Auth::check() ? Auth::user()->email : '' }}"
                });
            }
        });
    </script>

</body>

</html>
