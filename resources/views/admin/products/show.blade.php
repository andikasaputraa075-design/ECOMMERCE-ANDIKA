@extends('layouts.admin')

@section('title', 'Detail Produk')

@section('content')

<style>
    .product-header {
        background: linear-gradient(135deg, #064e3b, #16a34a);
        color: white;
        border-radius: 18px;
        padding: 24px 28px;
        box-shadow: 0 10px 30px rgba(0, 100, 60, 0.15);
        margin-bottom: 24px;
    }

    .islamic-card {
        border-radius: 18px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 100, 60, 0.08);
    }

    .gallery-thumb img {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .gallery-thumb img:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }

    .price-box {
        font-size: 1.4rem;
        font-weight: 700;
        color: #15803d;
    }

    .badge-pill {
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .arabic-note {
        font-family: 'Amiri', serif;
        font-size: 0.85rem;
        color: #065f46;
        opacity: 0.8;
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-12">

        {{-- HEADER --}}
        <div class="product-header d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-1">
                    🛍️ Detail Produk
                </h4>
                <small class="opacity-75">
                    ﷽ Tampilkan produk dengan kejujuran dan amanah
                </small>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.products.edit', $product) }}"
                    class="btn btn-warning text-white rounded-pill">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
                <a href="{{ route('admin.products.index') }}"
                    class="btn btn-light rounded-pill">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="row g-4">

            {{-- IMAGES --}}
            <div class="col-lg-5">
                <div class="card islamic-card">
                    <div class="card-body p-3">

                        {{-- PRIMARY --}}
                        <img src="{{ asset('storage/'.$product->primaryImage?->image_path) }}"
                            class="img-fluid rounded-4 mb-3 w-100"
                            style="object-fit:cover; max-height:320px">

                        {{-- GALLERY --}}
                        <div class="row g-2">
                            @foreach($product->images as $image)
                                <div class="col-4 gallery-thumb">
                                    <img src="{{ asset('storage/'.$image->image_path) }}"
                                        class="img-fluid border"
                                        style="object-fit:cover;height:90px;width:100%">
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>

            {{-- INFO --}}
            <div class="col-lg-7">
                <div class="card islamic-card h-100">
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-1">
                            {{ $product->name }}
                        </h4>

                        <p class="text-muted mb-2">
                            <i class="bi bi-tags me-1"></i>
                            {{ $product->category->name }}
                        </p>

                        {{-- PRICE --}}
                        <div class="price-box mb-3">
                            Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                            @if($product->discount_price)
                                <span class="text-muted fs-6 text-decoration-line-through ms-2">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            @endif
                        </div>

                        {{-- STATUS --}}
                        <div class="mb-3 d-flex gap-2">
                            <span class="badge-pill bg-{{ $product->is_active ? 'success-subtle text-success' : 'secondary-subtle text-secondary' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>

                            @if($product->is_featured)
                                <span class="badge-pill bg-warning-subtle text-warning">
                                    <i class="bi bi-star-fill me-1"></i> Unggulan
                                </span>
                            @endif
                        </div>

                        <hr>

                        {{-- DESCRIPTION --}}
                        <div class="mb-4">
                            {!! $product->description ?: '<span class="text-muted">Tidak ada deskripsi</span>' !!}
                        </div>

                        {{-- META --}}
                        <div class="row text-muted">
                            <div class="col-md-4 mb-2">
                                <strong class="text-dark">Stok</strong>
                                <div>{{ $product->stock }}</div>
                            </div>

                            <div class="col-md-4 mb-2">
                                <strong class="text-dark">Berat</strong>
                                <div>{{ $product->weight }} gram</div>
                            </div>

                            <div class="col-md-4 mb-2">
                                <strong class="text-dark">Dibuat</strong>
                                <div>{{ $product->created_at->format('d M Y') }}</div>
                            </div>
                        </div>

                        <div class="text-end mt-3 arabic-note">
                            وَقُلِ اعْمَلُوا فَسَيَرَى اللَّهُ عَمَلَكُمْ
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
