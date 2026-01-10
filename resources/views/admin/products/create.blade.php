{{-- resources/views/admin/products/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')

<style>
    .islamic-header {
        background: linear-gradient(135deg, #064e3b, #16a34a);
        color: #fff;
        border-radius: 22px;
        padding: 26px 30px;
        box-shadow: 0 14px 40px rgba(0, 100, 60, 0.2);
    }

    .islamic-card {
        border-radius: 22px;
        border: none;
        box-shadow: 0 14px 40px rgba(0, 100, 60, 0.08);
    }

    .section-title {
        font-weight: 700;
        color: #065f46;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-subtitle {
        font-size: 0.8rem;
        color: #6b7280;
        margin-bottom: 18px;
        font-style: italic;
    }

    .divider {
        border-top: 1px dashed #d1fae5;
        margin: 28px 0;
    }

    .form-control,
    .form-select {
        border-radius: 14px;
        padding: 10px 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #16a34a;
        box-shadow: 0 0 0 0.15rem rgba(22, 163, 74, 0.25);
    }

    .btn-islamic {
        background-color: #16a34a;
        border: none;
        color: white;
        border-radius: 16px;
        padding: 14px;
        font-size: 1rem;
        font-weight: 600;
    }

    .btn-islamic:hover {
        background-color: #15803d;
        color: white;
    }

    .arabic-note {
        font-family: 'Amiri', serif;
        font-size: 0.9rem;
        color: #065f46;
        opacity: 0.85;
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-12">

        {{-- HEADER --}}
        <div class="islamic-header mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-1">🕌 Tambah Produk Baru</h4>
                <small class="opacity-75">
                    ﷽ Bismillāh, niatkan usaha ini sebagai ibadah
                </small>
            </div>
            <a href="{{ route('admin.products.index') }}"
               class="btn btn-light fw-semibold rounded-pill px-4">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card islamic-card">
            <div class="card-body p-4 p-lg-5">

                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- INFORMASI PRODUK --}}
                    <div>
                        <div class="section-title">
                            <i class="bi bi-info-circle"></i> Informasi Produk
                        </div>
                        <div class="section-subtitle">
                            وَأَحْسِنْ كَمَا أَحْسَنَ ٱللَّهُ إِلَيْكَ
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Produk</label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="category_id"
                                    class="form-select @error('category_id') is-invalid @enderror"
                                    required>
                                <option value="">Pilih Kategori...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id')==$category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="form-label fw-semibold">Deskripsi Produk</label>
                            <textarea name="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Tuliskan deskripsi yang jujur dan jelas...">{{ old('description') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="divider"></div>

                    {{-- HARGA & STOK --}}
                    <div>
                        <div class="section-title">
                            <i class="bi bi-cash-stack"></i> Harga & Stok
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Harga (Rp)</label>
                                <input type="number" name="price"
                                       class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price') }}" min="1000" required>
                                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Harga Diskon</label>
                                <input type="number" name="discount_price"
                                       class="form-control @error('discount_price') is-invalid @enderror"
                                       value="{{ old('discount_price') }}">
                                @error('discount_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Stok</label>
                                <input type="number" name="stock"
                                       class="form-control @error('stock') is-invalid @enderror"
                                       value="{{ old('stock') }}" required>
                                @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Berat (gram)</label>
                            <input type="number" name="weight"
                                   class="form-control @error('weight') is-invalid @enderror"
                                   value="{{ old('weight') }}" required>
                            @error('weight') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="divider"></div>

                    {{-- GAMBAR --}}
                    <div>
                        <div class="section-title">
                            <i class="bi bi-images"></i> Gambar Produk
                        </div>

                        <input type="file" name="images[]"
                               class="form-control @error('images') is-invalid @enderror"
                               multiple>
                        <small class="text-muted">
                            Maks 10 gambar • JPG / PNG / WEBP • 2MB
                        </small>
                        @error('images') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @error('images.*') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="divider"></div>

                    {{-- STATUS --}}
                    <div>
                        <div class="section-title">
                            <i class="bi bi-toggle-on"></i> Status Produk
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="is_active"
                                           value="1"
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold">Aktif</label>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="is_featured"
                                           value="1"
                                           {{ old('is_featured') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold">Produk Unggulan</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SUBMIT --}}
                    <div class="d-grid mt-5">
                        <button class="btn btn-islamic">
                            <i class="bi bi-save me-1"></i> Simpan Produk
                        </button>
                        <small class="text-center mt-2 arabic-note">
                            إن شاء الله usaha ini membawa keberkahan
                        </small>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection
