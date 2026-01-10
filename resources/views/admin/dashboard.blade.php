@extends('layouts.admin')

@section('title', 'Halaman Admin Islami')

@section('content')

{{-- OPENING --}}
<div class="mb-5 animate__animated animate__fadeInDown">
    <h4 class="fw-bold mb-1 text-success opening-title">
        <span class="me-2 animate__animated animate__pulse animate__infinite">اللّٰه</span>
        بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْم
    </h4>
    <p class="text-muted mb-0 opening-subtitle">
        Selamat menjalankan amanah. Semoga Allah memberkahi setiap usaha dan transaksi.
    </p>
    <small class="text-success arabic-note d-block mt-1 opening-note">
        "وَمَا أَنْفَقْتُمْ مِن شَيْءٍ فَهُوَ يُخْلِفُهُ" — Semoga setiap usaha diganti berkah.
    </small>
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
        <div class="card h-100 border-0 shadow-sm summary-card-black animate__animated animate__fadeInUp animate__delay-{{ $loop->iteration }}s hover-scale shadow-hover"
             style="transition: transform 0.4s;">
            <div class="card-body d-flex justify-content-between align-items-center position-relative">

                {{-- Motivasi Islami Tooltip --}}
                <span class="position-absolute top-0 end-0 m-2 badge bg-success bg-opacity-25 text-white tooltip-custom" data-bs-toggle="tooltip" data-bs-placement="left" title="{{ $card['note'] }}">
                    ✨
                </span>

                <div>
                    <small class="text-uppercase text-muted fw-semibold card-title-black">{{ $card['title'] }}</small>
                    <h4 class="fw-bold text-success mt-1 card-value-black">
                        @if($card['title'] == 'Total Pendapatan')
                            Rp {{ number_format($card['value'], 0, ',', '.') }}
                        @else
                            {{ $card['value'] }}
                        @endif
                    </h4>
                    <small class="text-light arabic-note card-note-black">{{ $card['note'] }}</small>
                </div>
                <div class="icon-circle bg-success text-white animate__animated animate__bounce animate__infinite shadow-sm">
                    <i class="bi {{ $card['icon'] }} fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- PROGRESS BAR PENJUALAN 7 HARI --}}
<div class="row g-4">
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm h-100 chart-card animate__animated animate__fadeInLeft hover-shadow">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Penjualan 7 Hari Terakhir</h5>
                <small class="text-muted">Evaluasi usaha dengan hikmah</small>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="d-flex flex-column gap-3">
                    @foreach($revenueChart as $day)
                        <div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-semibold text-success">{{ \Carbon\Carbon::parse($day->date)->translatedFormat('D, d M') }}</span>
                                <span class="fw-bold text-success">Rp {{ number_format($day->total,0,',','.') }}</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 12px;">
                                @php
                                    $max = $revenueChart->max('total') ?: 1;
                                    $percent = ($day->total / $max) * 100;
                                @endphp
                                <div class="progress-bar bg-success" role="progressbar"
                                     style="width: {{ $percent }}%; transition: width 0.6s ease;"
                                     aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <small class="text-muted d-block mt-3">
                    Semoga setiap usaha diberkahi Allah SWT
                </small>
            </div>
        </div>
    </div>
</div>

{{-- RECENT ORDERS --}}
<div class="row g-4 mt-4">
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm h-100 recent-orders-card animate__animated animate__fadeInRight hover-shadow">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
                <small class="text-muted">Amanah dari para pelanggan</small>
            </div>

            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($recentOrders as $order)
                        <div class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center hover-shadow animate__animated animate__fadeInUp animate__delay-{{$loop->iteration}}s">
                            <div>
                                <div class="fw-semibold text-success order-number">#{{ $order->order_number }}</div>
                                <small class="text-muted">{{ $order->user->name }}</small>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold order-amount">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </div>
                                <span class="badge rounded-pill
                                    {{ $order->payment_status == 'paid'
                                        ? 'bg-success bg-opacity-15 text-success animate__animated animate__pulse animate__infinite'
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
<div class="card border-0 shadow-sm mt-4 top-products-card animate__animated animate__fadeInUp">
    <div class="card-header bg-transparent border-0 pt-4 px-4">
        <h5 class="fw-bold mb-0">Produk Terlaris</h5>
        <small class="text-muted">Produk yang paling diminati umat</small>
    </div>

    <div class="card-body px-4 pb-4">
        <div class="row g-4">
            @foreach($topProducts as $product)
                <div class="col-6 col-md-2 animate__animated animate__fadeInUp animate__delay-{{$loop->iteration}}s">
                    <div class="card h-100 border-0 shadow-sm text-center p-2 hover-scale shadow-hover product-card">
                        <img src="{{ $product->image_url }}"
                             class="rounded mb-2 product-image">
                        <h6 class="text-truncate mb-1 product-name">
                            {{ $product->name }}
                        </h6>
                        <small class="text-muted">{{ $product->sold }} terjual</small>
                        <div class="arabic-note mt-1 blessing-note">
                            مَبَارَك — Semoga berkah
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ANIMATE.CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css"/>

{{-- SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Bootstrap tooltip
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('.tooltip-custom'))
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
});
</script>

{{-- STYLE --}}
<style>
/* ------------------ HOVER & SHADOW ------------------ */
.hover-scale:hover { transform: scale(1.08); transition: transform 0.3s; }
.hover-shadow:hover { background-color: rgba(46,125,50,0.05); transition: background 0.3s; }
.shadow-hover { box-shadow: 0 4px 15px rgba(46,125,50,0.1); }

/* ------------------ ICON & CARD ------------------ */
.icon-circle { width:48px; height:48px; border-radius:50%; display:flex; align-items:center; justify-content:center; }

/* ------------------ ARABIC & OPENING ------------------ */
.arabic-note { font-family: 'Scheherazade', serif; color: #65a30d; opacity:0.85; display:block; text-align:center; }
.opening-title { font-family:'Scheherazade', serif; font-size:1.8rem; color:#2e7d32; text-shadow:0 0 8px rgba(46,125,50,0.3);}
.opening-subtitle { font-size:0.95rem; color:#000; }
.opening-note { font-size:0.8rem; font-style:italic; }

/* ------------------ SUMMARY CARDS ------------------ */
.summary-card-black { border-radius:12px; background: rgba(2,125,8,0.85); }
.card-title-black { color:#000; }
.card-value-black { color:#65a30d; }
.card-note-black { color:#d1fae5; font-size:0.75rem; }

/* ------------------ PROGRESS BAR ------------------ */
.chart-card { border-radius:12px; background: rgba(46,125,50,0.03); }
.progress { background-color: rgba(46,125,50,0.1); }
.progress-bar { background-color: #2e7d32; transition: width 0.6s ease; }

/* ------------------ RECENT ORDERS ------------------ */
.recent-orders-card { border-radius:12px; background: rgba(46,125,50,0.03); }
.order-number { color:#2e7d32; }
.order-amount { color:#14532d; }

/* ------------------ TOP PRODUCTS ------------------ */
.top-products-card { border-radius:12px; }
.product-card { border-radius:10px; background: rgba(46,125,50,0.05); }
.product-image { height:90px; object-fit:cover; }
.product-name { font-size:0.9rem; font-weight:600; }
.blessing-note { font-size:0.75rem; color:#065f46; }
</style>

@endsection
