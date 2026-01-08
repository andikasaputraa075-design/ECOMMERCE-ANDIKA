@extends('layouts.app')

@section('title', 'Beranda | Toko Jam Islami Premium')

@section('content')

{{-- HERO SECTION --}}
<section class="position-relative overflow-hidden text-white py-5"
         style="background: linear-gradient(135deg, #0f3d2e, #1b5e20);">
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 col-12">
                <span class="badge bg-warning text-dark px-3 py-2 mb-3 animate__animated animate__fadeInDown">
                    بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْم
                </span>

                <h1 class="fw-bold display-5 mt-3 animate__animated animate__fadeInLeft animate__delay-1s">
                    Jam Islami Premium<br>
                    <span class="text-warning animate__animated animate__heartBeat animate__infinite animate__slow">
                        Menjaga Waktu, Menjaga Amanah
                    </span>
                </h1>

                <p class="text-light opacity-75 fs-5 mt-3 animate__animated animate__fadeInUp animate__delay-2s">
                    Waktu adalah nikmat dari Allah.
                    Pilih jam berkualitas sebagai pengingat ibadah dan tanggung jawab.
                </p>

                <div class="d-flex gap-3 mt-4 animate__animated animate__fadeInUp animate__delay-3s">
                    <a href="{{ route('catalog.index') }}" class="btn btn-warning btn-lg px-4 shadow-lg">
                        <i class="bi bi-cart3 me-2"></i>Belanja Sekarang
                    </a>
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline-light btn-lg px-4 shadow-lg">
                        Lihat Koleksi
                    </a>
                </div>
            </div>

            <div class="col-lg-6 col-12 text-center position-relative">
                <img src="{{ asset('assets/images/logos/islami.png') }}"
                     class="img-fluid rounded-5 shadow-lg hero-img"
                     style="max-height: 450px; transition: transform 0.6s;"
                     alt="Jam Islami Premium">
            </div>
        </div>
    </div>
</section>

{{-- CATEGORY SECTION --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold animate__animated animate__fadeInUp">Kategori Jam</h2>
            <p class="text-muted fs-6 animate__animated animate__fadeInUp animate__delay-1s">
                Pilihan jam yang mendukung aktivitas dunia & akhirat
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                       class="text-decoration-none text-dark">
                        <div class="card border-0 h-100 shadow-sm text-center p-4 category-card animate__animated animate__fadeInUp animate__delay-{{$loop->iteration}}s"
                             style="transition: transform 0.4s;">
                            <img src="{{ $category->image_url }}"
                                 class="rounded-circle mb-3 hover-scale"
                                 width="88" height="88"
                                 style="object-fit: cover;">
                            <h6 class="fw-semibold mb-1">{{ $category->name }}</h6>
                            <small class="text-muted">
                                {{ $category->products_count }} Produk
                            </small>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FEATURED PRODUCT --}}
<section class="py-5" style="background: #e8f5e9;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold animate__animated animate__fadeInLeft">Produk Pilihan</h2>
                <small class="text-muted animate__animated animate__fadeInLeft animate__delay-1s">
                    Rekomendasi terbaik, insyaAllah berkah
                </small>
            </div>
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-success rounded-pill px-4 shadow-sm animate__animated animate__fadeInRight">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($featuredProducts as $product)
                <div class="col-6 col-md-4 col-lg-3 animate__animated animate__fadeInUp animate__delay-{{$loop->iteration}}s">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ISLAMIC PROMO --}}
<section class="py-5 text-white"
         style="background: linear-gradient(135deg, #004d40, #2e7d32);">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-12">
                <div class="h-100 p-5 rounded-4 shadow-lg bg-dark bg-opacity-50 animate__animated animate__fadeInLeft">
                    <span class="badge bg-warning text-dark mb-3 animate__animated animate__pulse animate__infinite">Promo Berkah</span>
                    <h3 class="fw-bold">Diskon Sunnah</h3>
                    <p class="opacity-75">
                        Hemat hingga <strong>50%</strong> untuk produk pilihan
                        <br>Karena berdagang dengan jujur adalah ibadah
                    </p>
                    <a href="#" class="btn btn-light fw-semibold mt-2 shadow-sm">
                        Lihat Promo
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-12">
                <div class="h-100 p-5 rounded-4 shadow-lg bg-dark bg-opacity-50 animate__animated animate__fadeInRight">
                    <span class="badge bg-warning text-dark mb-3 animate__animated animate__pulse animate__infinite">Muslim Baru</span>
                    <h3 class="fw-bold">Voucher Rp 50.000</h3>
                    <p class="opacity-75">
                        Untuk pembelian pertama
                        <br>Semoga membawa keberkahan
                    </p>
                    <a href="{{ route('register') }}" class="btn btn-light fw-semibold mt-2 shadow-sm">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- LATEST PRODUCT --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold animate__animated animate__fadeInUp">Produk Terbaru</h2>
            <p class="text-muted animate__animated animate__fadeInUp animate__delay-1s">
                Koleksi terbaru untuk menemani setiap waktu shalat & aktivitas
            </p>
        </div>

        <div class="row g-4">
            @foreach($latestProducts as $product)
                <div class="col-6 col-md-4 col-lg-3 animate__animated animate__fadeInUp animate__delay-{{$loop->iteration}}s">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CUSTOM STYLES --}}
<style>
    /* Hover zoom image */
    .hero-img:hover {
        transform: scale(1.05);
    }

    .hover-scale:hover {
        transform: scale(1.15);
        transition: transform 0.4s ease-in-out;
    }

    /* Animate.css CDN */
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css"/>

@endsection
