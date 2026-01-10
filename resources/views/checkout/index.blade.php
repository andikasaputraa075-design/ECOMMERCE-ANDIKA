@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- HEADER --}}
    <h1 class="fw-bold mb-5 text-success">
        <i class="bi bi-bag-check me-2"></i>Checkout
    </h1>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        <div class="row g-4">
            {{-- INFORMASI PENGIRIMAN --}}
            <div class="col-lg-8">
                <div class="card shadow-sm rounded-4 border-0">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-4 text-success fw-bold">
                            <i class="bi bi-truck me-2"></i>Informasi Pengiriman
                        </h5>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Penerima</label>
                            <input type="text"
                                   name="name"
                                   value="{{ auth()->user()->name }}"
                                   class="form-control rounded-3 shadow-sm"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Telepon</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control rounded-3 shadow-sm"
                                   placeholder="0812xxxxxxx"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Lengkap</label>
                            <textarea name="address"
                                      rows="3"
                                      class="form-control rounded-3 shadow-sm"
                                      placeholder="Jl. Contoh No. 123, Kota, Provinsi"
                                      required></textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RINGKASAN PESANAN --}}
            <div class="col-lg-4">
                <div class="card shadow-sm rounded-4 border-0 position-sticky" style="top: 1rem;">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-4 text-success fw-bold">
                            <i class="bi bi-card-list me-2"></i>Ringkasan Pesanan
                        </h5>

                        <div class="mb-3" style="max-height: 260px; overflow-y: auto;">
                            @foreach($cart->items as $item)
                                <div class="d-flex justify-content-between align-items-center mb-2 small">
                                    <span class="text-truncate" style="max-width: 180px;">
                                        {{ $item->product->name }} x {{ $item->quantity }}
                                    </span>
                                    <span class="fw-semibold text-success">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between fw-bold mb-4 fs-5">
                            <span>Total</span>
                            <span class="text-success">
                                Rp {{ number_format($cart->items->sum('subtotal'), 0, ',', '.') }}
                            </span>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-3 fw-semibold rounded-3 shadow-sm">
                            <i class="bi bi-bag-check me-2"></i>Buat Pesanan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

</div>
@endsection
