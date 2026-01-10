@extends('layouts.admin')

@section('title', 'Daftar Produk')

@section('content')

<style>
    .islamic-header {
        background: linear-gradient(135deg, #064e3b, #16a34a);
        color: white;
        border-radius: 20px;
        padding: 24px 28px;
        box-shadow: 0 12px 36px rgba(0, 100, 60, 0.15);
    }

    .islamic-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 12px 40px rgba(0, 100, 60, 0.08);
    }

    .table-islamic th {
        background-color: #ecfdf5;
        color: #065f46;
        font-weight: 700;
        border: none;
        padding: 14px;
    }

    .table-islamic td {
        border-color: #ecfdf5;
        vertical-align: middle;
        padding: 14px;
    }

    .islamic-badge {
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .filter-box {
        background-color: #ffffff;
        border-radius: 18px;
        padding: 18px;
        box-shadow: 0 8px 24px rgba(0, 100, 60, 0.06);
    }

    .form-control,
    .form-select {
        border-radius: 14px;
        padding: 10px 14px;
    }

    .action-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .arabic-note {
        font-family: 'Amiri', serif;
        font-size: 0.85rem;
        color: #065f46;
        opacity: 0.75;
    }
</style>

{{-- HEADER --}}
<div class="islamic-header mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-1 fw-bold">🛍️ Daftar Produk</h4>
        <small class="opacity-75">
            ﷽ Kelola produk dengan amanah dan keberkahan
        </small>
    </div>
    <a href="{{ route('admin.products.create') }}"
        class="btn btn-light fw-semibold rounded-pill">
        <i class="bi bi-plus-circle"></i> Tambah Produk
    </a>
</div>

{{-- FILTER --}}
<form method="GET" class="filter-box row g-3 mb-4 align-items-end">
    <div class="col-md-4">
        <label class="form-label fw-semibold">Cari Produk</label>
        <input type="text" name="search" class="form-control"
            placeholder="Nama produk..."
            value="{{ request('search') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Kategori</label>
        <select name="category" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ request('category')==$category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-outline-success w-100 rounded-pill">
            <i class="bi bi-funnel"></i> Filter
        </button>
    </div>
</form>

{{-- TABLE --}}
<div class="card islamic-card">
    <div class="table-responsive">
        <table class="table table-islamic table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <img src="{{ $product->primaryImage?->image_url ?? asset('img/no-image.png') }}"
                            class="rounded-circle shadow-sm"
                            width="56" height="56">
                    </td>

                    <td>
                        <div class="fw-semibold">{{ $product->name }}</div>
                    </td>

                    <td>
                        <span class="text-muted">{{ $product->category->name }}</span>
                    </td>

                    <td class="fw-bold text-success">
                        Rp {{ number_format($product->price) }}
                    </td>

                    <td>
                        <span class="islamic-badge bg-info-subtle text-dark">
                            {{ $product->stock }} pcs
                        </span>
                    </td>

                    <td>
                        @if($product->is_active)
                            <span class="islamic-badge bg-success-subtle text-success">
                                Aktif
                            </span>
                        @else
                            <span class="islamic-badge bg-secondary-subtle text-secondary">
                                Tidak Aktif
                            </span>
                        @endif
                    </td>

                    <td class="text-end pe-4">
                        <a href="{{ route('admin.products.show', $product) }}"
                            class="btn btn-sm btn-outline-info rounded-circle action-btn me-1"
                            title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>

                        <a href="{{ route('admin.products.edit', $product) }}"
                            class="btn btn-sm btn-outline-warning rounded-circle action-btn"
                            title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        ✨ Belum ada produk tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- PAGINATION --}}
<div class="mt-4">
    {{ $products->links('pagination::bootstrap-5') }}
</div>

{{-- FOOT NOTE --}}
<div class="text-center arabic-note mt-4">
    وَقُلِ ٱعْمَلُوا۟ فَسَيَرَى ٱللَّهُ عَمَلَكُمْ
</div>

<div class="text-center mt-4 mb-2 text-muted">
    <small>“فَإِنَّ مَعَ الْعُسْرِ يُسْرًا” – Sesungguhnya bersama kesulitan ada kemudahan (QS. Al-Insyirah: 6)</small>
</div>

@endsection
