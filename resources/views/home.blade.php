@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- HERO SECTION --}}
<section class="position-relative overflow-hidden bg-dark text-white py-5">
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 col-12">
                <span class="badge bg-warning text-dark px-3 py-2 mb-3">
                    Toko Jam Terpercaya
                </span>

                <h1 class="fw-bold display-4 mt-3">
                    Jam Premium<br>
                    <span class="text-warning">Untuk Setiap Momen</span>
                </h1>

                <p class="text-light opacity-75 fs-5 mt-3">
                    Koleksi jam original dengan kualitas terbaik dan desain elegan.
                </p>

                <div class="d-flex gap-3 mt-4">
                    <a href="{{ route('catalog.index') }}" class="btn btn-warning btn-lg px-4">
                        <i class="bi bi-cart3 me-2"></i>Belanja Sekarang
                    </a>
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline-light btn-lg px-4">
                        Lihat Koleksi
                    </a>
                </div>
            </div>

            <div class="col-lg-6 col-12 text-center">
                <div class="position-relative">
                    <img src="{{ asset('assets/images/logos/jamkuning.jpg') }}"
                         class="img-fluid rounded-5 shadow-lg"
                         style="max-height: 450px;"
                         alt="Jam Premium">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CATEGORY SECTION --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Kategori Jam</h2>
            <p class="text-muted fs-6">
                Temukan jam sesuai kebutuhan dan gaya Anda
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                       class="text-decoration-none text-dark">
                        <div class="card border-0 h-100 shadow-sm text-center p-4 category-card">
                            <div class="mb-3">
                                <img src="{{ $category->image_url }}"
                                     class="rounded-circle"
                                     width="88"
                                     height="88"
                                     style="object-fit: cover;">
                            </div>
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
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Produk Unggulan</h2>
                <small class="text-muted">
                    Pilihan terbaik dari koleksi kami
                </small>
            </div>
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($featuredProducts as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- PROMO SECTION --}}
<section class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-12">
                <div class="h-100 p-5 rounded-4 shadow-lg"
                     style="background: linear-gradient(135deg, #ff9800, #ff5722);">
                    <span class="badge bg-light text-dark mb-3">
                        Promo Terbatas
                    </span>
                    <h3 class="fw-bold">Flash Sale</h3>
                    <p class="opacity-75">
                        Diskon hingga <strong>50%</strong> untuk produk pilihan
                    </p>
                    <a href="#" class="btn btn-light fw-semibold mt-2">
                        Lihat Promo
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-12">
                <div class="h-100 p-5 rounded-4 shadow-lg"
                     style="background: linear-gradient(135deg, #3f51b5, #1a237e);">
                    <span class="badge bg-light text-dark mb-3">
                        Member Baru
                    </span>
                    <h3 class="fw-bold">Voucher Rp 50.000</h3>
                    <p class="opacity-75">
                        Khusus untuk pembelian pertama Anda
                    </p>
                    <a href="{{ route('register') }}" class="btn btn-light fw-semibold mt-2">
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
            <h2 class="fw-bold">Produk Terbaru</h2>
            <p class="text-muted">
                Koleksi jam terbaru yang baru saja hadir
            </p>
        </div>

        <div class="row g-4">
            @foreach($latestProducts as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
