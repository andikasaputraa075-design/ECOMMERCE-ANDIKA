@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

{{-- SUMMARY CARDS --}}
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 border-0 shadow-sm bg-success bg-opacity-10">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-uppercase text-muted fw-semibold">Total Pendapatan</small>
                    <h4 class="fw-bold text-success mt-1">
                        Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                    </h4>
                </div>
                <div class="icon-circle bg-success text-white">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 border-0 shadow-sm bg-warning bg-opacity-10">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-uppercase text-muted fw-semibold">Perlu Diproses</small>
                    <h4 class="fw-bold text-warning mt-1">
                        {{ $stats['pending_orders'] }}
                    </h4>
                </div>
                <div class="icon-circle bg-warning text-white">
                    <i class="bi bi-truck fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 border-0 shadow-sm bg-danger bg-opacity-10">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-uppercase text-muted fw-semibold">Stok Menipis</small>
                    <h4 class="fw-bold text-danger mt-1">
                        {{ $stats['low_stock'] }}
                    </h4>
                </div>
                <div class="icon-circle bg-danger text-white">
                    <i class="bi bi-exclamation-circle fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 border-0 shadow-sm bg-primary bg-opacity-10">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-uppercase text-muted fw-semibold">Total Produk</small>
                    <h4 class="fw-bold text-primary mt-1">
                        {{ $stats['total_products'] }}
                    </h4>
                </div>
                <div class="icon-circle bg-primary text-white">
                    <i class="bi bi-boxes fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CHART & RECENT ORDERS --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Grafik Penjualan 7 Hari Terakhir</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div style="height: 300px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($recentOrders as $order)
                        <div class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold text-primary">#{{ $order->order_number }}</div>
                                <small class="text-muted">{{ $order->user->name }}</small>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </div>
                                <span class="badge rounded-pill
                                    {{ $order->payment_status == 'paid'
                                        ? 'bg-success bg-opacity-10 text-success'
                                        : 'bg-secondary bg-opacity-10 text-secondary' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-footer bg-transparent border-0 text-center pb-4">
                <a href="{{ route('admin.orders.index') }}" class="fw-semibold text-decoration-none">
                    Lihat Semua Pesanan →
                </a>
            </div>
        </div>
    </div>
</div>

{{-- TOP PRODUCTS --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-transparent border-0 pt-4 px-4">
        <h5 class="fw-bold mb-0">Produk Terlaris</h5>
    </div>

    <div class="card-body px-4 pb-4">
        <div class="row g-4">
            @foreach($topProducts as $product)
                <div class="col-6 col-md-2">
                    <div class="card h-100 border-0 shadow-sm text-center p-2">
                        <img src="{{ $product->image_url }}"
                             class="rounded mb-2"
                             style="height: 90px; object-fit: cover;">
                        <h6 class="text-truncate mb-1" style="font-size: 0.9rem">
                            {{ $product->name }}
                        </h6>
                        <small class="text-muted">{{ $product->sold }} terjual</small>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const ctx = document.getElementById('revenueChart');
    const labels = {!! json_encode($revenueChart->pluck('date')) !!};
    const data = {!! json_encode($revenueChart->pluck('total')) !!};

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,.15)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    ticks: {
                        callback: value =>
                            'Rp ' + new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value)
                    }
                },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>

@endsection
