@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->order_number)

@section('content')

<style>
    .order-header {
        background: linear-gradient(135deg, #064e3b, #16a34a);
        color: #fff;
        border-radius: 18px;
        padding: 22px 26px;
        box-shadow: 0 10px 30px rgba(0, 100, 60, 0.15);
        margin-bottom: 24px;
    }

    .islamic-card {
        border-radius: 18px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 100, 60, 0.08);
    }

    .item-row {
        padding: 12px;
        border-radius: 14px;
        transition: background 0.2s ease;
    }

    .item-row:hover {
        background: #f0fdf4;
    }

    .status-badge {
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

    .btn-islamic {
        background-color: #16a34a;
        border: none;
        color: white;
        border-radius: 14px;
        padding: 10px;
        font-weight: 600;
    }

    .btn-islamic:hover {
        background-color: #15803d;
        color: white;
    }

    .form-select {
        border-radius: 12px;
    }
</style>

{{-- HEADER --}}
<div class="order-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-1">
            🧾 Detail Pesanan #{{ $order->order_number }}
        </h4>
        <small class="opacity-75">
            ﷽ Amanah dalam setiap transaksi
        </small>
    </div>

    <span class="status-badge
        @if($order->status == 'pending') bg-warning-subtle text-warning
        @elseif($order->status == 'processing') bg-info-subtle text-info
        @elseif($order->status == 'completed') bg-success-subtle text-success
        @else bg-danger-subtle text-danger @endif
    ">
        {{ ucfirst($order->status) }}
    </span>
</div>

<div class="row">
    {{-- ITEM PESANAN --}}
    <div class="col-lg-8">
        <div class="card islamic-card mb-4">
            <div class="card-header bg-white py-3 px-4">
                <h5 class="mb-0 fw-bold">📦 Item Pesanan</h5>
            </div>

            <div class="card-body px-4">
                @foreach($order->items as $item)
                    <div class="d-flex align-items-center mb-3 item-row">
                        <img src="{{ $item->product->image_url }}"
                            class="rounded-circle me-3"
                            style="width: 60px; height: 60px; object-fit: cover;">

                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $item->product->name }}</div>
                            <small class="text-muted">
                                {{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}
                            </small>
                        </div>

                        <div class="fw-bold text-success">
                            Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                <hr>

                <div class="d-flex justify-content-between align-items-center fs-5 fw-bold">
                    <span>Total Pembayaran</span>
                    <span class="text-success">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>

                <div class="text-end mt-2 arabic-note">
                    وَأَوْفُوا الْكَيْلَ وَالْمِيزَانَ بِالْقِسْطِ
                </div>
            </div>
        </div>
    </div>

    {{-- SIDEBAR --}}
    <div class="col-lg-4">

        {{-- CUSTOMER --}}
        <div class="card islamic-card mb-4">
            <div class="card-header bg-white py-3 px-4">
                <h6 class="mb-0 fw-bold">👤 Info Customer</h6>
            </div>
            <div class="card-body px-4">
                <p class="mb-1 fw-semibold">{{ $order->user->name }}</p>
                <p class="mb-0 text-muted">{{ $order->user->email }}</p>
            </div>
        </div>

        {{-- UPDATE STATUS --}}
        <div class="card islamic-card bg-light">
            <div class="card-body px-4">
                <h6 class="fw-bold mb-2">⚙️ Update Status Pesanan</h6>
                <small class="text-muted d-block mb-3">
                    Status saat ini: <strong>{{ ucfirst($order->status) }}</strong>
                </small>

                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <select name="status" class="form-select">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>
                                Processing (Dikemas)
                            </option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>
                                Completed (Selesai/Dikirim)
                            </option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                Cancelled (Dibatalkan)
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-islamic w-100">
                        <i class="bi bi-check-circle me-1"></i> Update Status
                    </button>
                </form>

                @if($order->status == 'cancelled')
                    <div class="alert alert-danger mt-3 mb-0 small rounded-3">
                        <i class="bi bi-info-circle"></i>
                        Pesanan ini telah dibatalkan. Stok produk dikembalikan otomatis.
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

@endsection
