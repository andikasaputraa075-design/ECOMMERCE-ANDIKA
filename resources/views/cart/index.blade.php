@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-4">

    {{-- HEADER --}}
    <h2 class="mb-4 text-success fw-bold">
        <i class="bi bi-cart3 me-2"></i>Keranjang Belanja
    </h2>

    @if($cart && $cart->items->count())
        <div class="row g-4">

            {{-- CART ITEMS --}}
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-success text-success">
                                <tr>
                                    <th style="width: 50%">Produk</th>
                                    <th class="text-center">Harga</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart->items as $item)
                                    <tr class="align-middle">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $item->product->image_url }}"
                                                     class="rounded-3 shadow-sm me-3"
                                                     width="60" height="60"
                                                     style="object-fit: cover;">
                                                <div>
                                                    <a href="{{ route('catalog.show', $item->product->slug) }}"
                                                       class="text-decoration-none text-dark fw-semibold">
                                                        {{ Str::limit($item->product->name, 40) }}
                                                    </a>
                                                    <div class="small text-muted">
                                                        {{ $item->product->category->name }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle fw-semibold text-success">
                                            {{ $item->product->formatted_price }}
                                        </td>
                                        <td class="text-center align-middle">
                                            <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                                  class="d-inline-flex align-items-center">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity"
                                                       value="{{ $item->quantity }}"
                                                       min="1" max="{{ $item->product->stock }}"
                                                       class="form-control form-control-sm text-center rounded-3"
                                                       style="width: 70px;"
                                                       onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td class="text-end align-middle fw-bold text-success">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </td>
                                        <td class="align-middle">
                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle"
                                                        onclick="return confirm('Hapus item ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ORDER SUMMARY --}}
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-success text-white rounded-top-4">
                        <h5 class="mb-0 fw-semibold">Ringkasan Belanja</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Harga ({{ $cart->items->sum('quantity') }} barang)</span>
                            <span class="fw-semibold text-success">Rp {{ number_format($cart->items->sum('subtotal'), 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold text-success fs-5">
                                Rp {{ number_format($cart->items->sum('subtotal'), 0, ',', '.') }}
                            </span>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-success w-100 btn-lg rounded-3 mb-2">
                            <i class="bi bi-credit-card me-2"></i>Checkout
                        </a>
                        <a href="{{ route('catalog.index') }}" class="btn btn-outline-success w-100 rounded-3 mb-2">
                            <i class="bi bi-arrow-left me-2"></i>Lanjut Belanja
                        </a>
                        {{-- Tombol Kembali ke Beranda --}}
                        <a href="{{ route('home') }}" class="btn btn-outline-success w-100 rounded-3">
                            <i class="bi bi-house-door me-2"></i>Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>

        </div>
    @else
        {{-- EMPTY CART --}}
        <div class="text-center py-5">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <h4 class="mt-3 fw-semibold">Keranjang Kosong</h4>
            <p class="text-muted mb-4">Belum ada produk di keranjang belanja kamu</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-success btn-lg rounded-3 mb-2">
                <i class="bi bi-bag me-2"></i>Mulai Belanja
            </a>
            {{-- Tombol Kembali ke Beranda --}}
            <a href="{{ route('home') }}" class="btn btn-outline-success btn-lg rounded-3">
                <i class="bi bi-house-door me-2"></i>Kembali ke Beranda
            </a>
            <p class="mt-3 arabic-note" style="font-family:'Amiri', serif; font-size:0.9rem; color:#065f46;">
                إن شاء الله menjadi usaha yang penuh keberkahan
            </p>
        </div>
    @endif
</div>
@endsection
