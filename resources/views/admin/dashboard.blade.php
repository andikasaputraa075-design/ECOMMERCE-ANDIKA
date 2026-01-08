@extends('layouts.admin')

@section('title', 'Dashboard | Admin Islami')

@section('content')

{{-- OPENING --}}
<div class="mb-4 animate__animated animate__fadeInDown">
    <h4 class="fw-bold mb-1 text-success" style="font-family: 'Scheherazade', serif; font-size:1.6rem;">
        <span class="me-2 animate__animated animate__pulse animate__infinite">اللّٰه</span>
        بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْم
    </h4>
    <p class="text-muted mb-0">
        Selamat menjalankan amanah. Semoga Allah memberkahi setiap usaha dan transaksi.
    </p>
</div>

{{-- SUMMARY CARDS --}}
<div class="row g-4 mb-4">
    @php
        $summaryCards = [
            ['title'=>'Total Pendapatan', 'value'=>$stats['total_revenue'], 'icon'=>'bi-cash-stack', 'color'=>'success', 'note'=>'Rezeki yang dititipkan Allah'],
            ['title'=>'Perlu Diproses', 'value'=>$stats['pending_orders'], 'icon'=>'bi-truck', 'color'=>'warning', 'note'=>'Segera tunaikan hak pelanggan'],
            ['title'=>'Stok Menipis', 'value'=>$stats['low_stock'], 'icon'=>'bi-exclamation-circle', 'color'=>'danger', 'note'=>'Amanah perlu dijaga'],
            ['title'=>'Total Produk', 'value'=>$stats['total_products'], 'icon'=>'bi-boxes', 'color'=>'primary', 'note'=>'Dikelola dengan kejujuran'],
        ];
    @endphp

    @foreach($summaryCards as $card)
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 border-0 shadow-sm bg-{{ $card['color'] }} bg-opacity-10 animate__animated animate__fadeInUp animate__delay-{{ $loop->iteration }}s" style="transition: transform 0.4s;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-uppercase text-muted fw-semibold">{{ $card['title'] }}</small>
                    <h4 class="fw-bold text-{{ $card['color'] }} mt-1">
                        @if($card['title'] == 'Total Pendapatan')
                            Rp {{ number_format($card['value'], 0, ',', '.') }}
                        @else
                            {{ $card['value'] }}
                        @endif
                    </h4>
                    <small class="text-muted">{{ $card['note'] }}</small>
                </div>
                <div class="icon-circle bg-{{ $card['color'] }} text-white animate__animated animate__bounce animate__infinite">
                    <i class="bi {{ $card['icon'] }} fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- CHART & RECENT ORDERS --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100 animate__animated animate__fadeInLeft">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Grafik Penjualan</h5>
                <small class="text-muted">7 hari terakhir — evaluasi usaha dengan hikmah</small>
            </div>
            <div class="card-body px-4 pb-4">
                <div style="height: 300px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100 animate__animated animate__fadeInRight">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
                <small class="text-muted">Amanah dari para pelanggan</small>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($recentOrders as $order)
                        <div class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center hover-shadow animate__animated animate__fadeInUp animate__delay-{{$loop->iteration}}s" style="transition: background 0.3s;">
                            <div>
                                <div class="fw-semibold text-success">#{{ $order->order_number }}</div>
                                <small class="text-muted">{{ $order->user->name }}</small>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </div>
                                <span class="badge rounded-pill
                                    {{ $order->payment_status == 'paid'
                                        ? 'bg-success bg-opacity-10 text-success animate__animated animate__pulse animate__infinite'
                                        : 'bg-secondary bg-opacity-10 text-secondary' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-footer bg-transparent border-0 text-center pb-4">
                <a href="{{ route('admin.orders.index') }}"
                   class="fw-semibold text-decoration-none text-success">
                    Lihat Semua Pesanan →
                </a>
            </div>
        </div>
    </div>
</div>

{{-- TOP PRODUCTS --}}
<div class="card border-0 shadow-sm mt-4 animate__animated animate__fadeInUp">
    <div class="card-header bg-transparent border-0 pt-4 px-4">
        <h5 class="fw-bold mb-0">Produk Terlaris</h5>
        <small class="text-muted">Produk yang paling diminati umat</small>
    </div>

    <div class="card-body px-4 pb-4">
        <div class="row g-4">
            @foreach($topProducts as $product)
                <div class="col-6 col-md-2 animate__animated animate__fadeInUp animate__delay-{{$loop->iteration}}s">
                    <div class="card h-100 border-0 shadow-sm text-center p-2 hover-scale" style="transition: transform 0.3s;">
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
                borderColor: '#2e7d32',
                backgroundColor: 'rgba(46,125,50,.15)',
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

{{-- ANIMATE.CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css"/>

<style>
.hover-scale:hover {
    transform: scale(1.08);
}
.hover-shadow:hover {
    background-color: rgba(46,125,50,0.05);
}
.icon-circle {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

@endsection
