@extends('layouts.app')

@section('title', 'Wishlist Saya')

@section('content')
    <div class="container py-5">

        {{-- HEADER --}}
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 fw-bold text-success">
                    <i class="bi bi-heart-fill me-2"></i>Wishlist Saya
                </h1>
                {{-- TOMBOL KEMBALI --}}
                <div class="mb-3">
                    <a href="{{ url()->previous() }}" class="btn btn-outline-success fw-semibold rounded-pill shadow-sm">
                        <i class="bi bi-arrow-left me-2"></i> Kembali
                    </a>
                </div>

                <small class="text-muted arabic-note">
                    ﷽ Semoga setiap usaha kita diberkahi Allah
                </small>
            </div>
            @if ($products->count())
                <span class="badge bg-success fs-6">{{ $products->total() }} Produk Tersimpan</span>
            @endif
        </div>

        @if ($products->count())
            {{-- DESKRIPSI SEDIKIT --}}
            <div class="mb-3 p-3 bg-light rounded-4 shadow-sm border-start border-success border-3">
                <p class="mb-0 text-success fw-medium">
                    📌 Produk-produk yang kamu simpan di wishlist ini adalah pilihan terbaikmu.
                    Semoga setiap pilihan menjadi amal yang membawa berkah dan manfaat.
                </p>
                <small class="text-muted arabic-note">
                    "وَأَحْسِنْ كَمَا أَحْسَنَ ٱللَّهُ إِلَيْكَ"
                </small>
            </div>

            {{-- GRID PRODUK --}}
            <div class="row row-cols-2 row-cols-md-4 g-4 mt-2">
                @foreach ($products as $product)
                    <div class="col">
                        <div class="card shadow-sm rounded-4 border-0 h-100 position-relative overflow-hidden hover-scale">
                            <x-product-card :product="$product" />

                            {{-- Label Islami tambahan --}}
                            @if ($product->is_featured)
                                <span
                                    class="position-absolute top-0 start-0 bg-success text-white px-2 py-1 rounded-bottom-end fw-semibold small">
                                    مميز
                                </span>
                            @endif
                            @if ($product->discount_price && $product->discount_price > 0)
                                <span
                                    class="position-absolute top-0 end-0 bg-danger text-white px-2 py-1 rounded-bottom-start fw-semibold small">
                                    خصم
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- PAGINASI --}}
            <div class="mt-4 d-flex justify-content-center">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @else
            {{-- WISHLIST KOSONG --}}
            <div class="text-center py-5 bg-light rounded-4 shadow-sm border border-dashed border-success">
                <div class="mb-3">
                    <i class="bi bi-heart text-success" style="font-size: 5rem;"></i>
                </div>
                <h3 class="h5 fw-semibold text-dark">Wishlist Kosong</h3>
                <p class="text-muted mt-2">
                    Simpan produk yang kamu sukai di sini agar tidak lupa.
                    Semoga setiap pilihan belanja menjadi berkah.
                </p>
                <p class="arabic-note mb-3" style="font-size:0.9rem;">
                    تَبَّرَكْتُمْ فِي كُلِّ مَا تَشْتَرُونَ InshaAllah
                </p>
                <a href="{{ route('catalog.index') }}"
                    class="btn btn-success mt-3 px-5 py-2 fw-semibold rounded-pill shadow-sm">
                    <i class="bi bi-bag me-2"></i>Mulai Belanja
                </a>
            </div>
        @endif

    </div>

    {{-- STYLE TAMBAHAN --}}
    @push('styles')
        <style>
            /* Hover scale effect untuk product card */
            .hover-scale:hover {
                transform: scale(1.03);
                transition: transform 0.3s ease;
            }

            /* Border dashed untuk wishlist kosong */
            .border-dashed {
                border-style: dashed !important;
            }

            /* Arabic note styling */
            .arabic-note {
                font-family: 'Amiri', serif;
                color: #065f46;
                opacity: 0.85;
                display: block;
                text-align: center;
            }
        </style>
    @endpush

@endsection
