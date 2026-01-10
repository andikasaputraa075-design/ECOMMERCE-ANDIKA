@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')

<style>
/* ------------------- HEADER ------------------- */
.islamic-header {
    background: linear-gradient(135deg, #0f5132, #65a30d); /* hijau islami gelap ke terang */
    color: white;
    border-radius: 20px;
    padding: 22px 26px;
    box-shadow: 0 12px 36px rgba(46,125,50,0.5);
}
.islamic-header h4 {
    font-weight: 700;
    font-size: 1.5rem;
}
.islamic-header small {
    opacity: 0.85;
    font-family: 'Scheherazade', serif;
}

/* ------------------- CARD ------------------- */
.islamic-card {
    border-radius: 20px;
    border: none;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
    transition: transform 0.3s;
}
.islamic-card:hover {
    transform: translateY(-3px);
}

/* ------------------- FORM CONTROL ------------------- */
.form-control,
.form-select {
    border-radius: 14px;
    padding: 10px 14px;
    border: 1px solid #65a30d;
}
.form-control:focus,
.form-select:focus {
    border-color: #0f5132;
    box-shadow: 0 0 0 0.2rem rgba(46,125,50,0.25);
}

/* ------------------- SECTION TITLE ------------------- */
.section-title {
    font-weight: 700;
    color: #14532d;
    margin-bottom: 16px;
    font-size: 1.05rem;
}

/* ------------------- ARABIC NOTE ------------------- */
.arabic-note {
    font-family: 'Scheherazade', serif;
    font-size: 0.85rem;
    color: #0f5132;
    opacity: 0.85;
    text-align: center;
}

/* ------------------- GAMBAR PRODUK ------------------- */
.card-img-top {
    border-radius: 12px;
    object-fit: cover;
}
.card-body .form-check-label {
    font-size: 0.8rem;
}

/* ------------------- TOMBOL ------------------- */
.btn-primary, .btn-success, .btn-warning {
    border-radius: 50px;
    font-weight: 600;
}
.btn-warning {
    background: #65a30d;
    border: none;
}
.btn-warning:hover {
    background: #4d7c0f;
}

/* ------------------- INPUT SWITCH ------------------- */
.form-check-input:checked {
    background-color: #65a30d;
    border-color: #4d7c0f;
}

/* ------------------- TAMBAHAN ------------------- */
small.text-muted {
    color: #52734d !important;
}
</style>

<div class="row justify-content-center">
    <div class="col-lg-12">

        {{-- HEADER --}}
        <div class="islamic-header mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-bold">
                    ✏️ Edit Produk
                </h4>
                <small>
                    ﷽ Perbarui produk dengan amanah dan ketelitian
                </small>
            </div>
            <a href="{{ route('admin.products.index') }}"
               class="btn btn-light fw-semibold rounded-pill">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('admin.products.update', $product) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- INFORMASI PRODUK --}}
            <div class="card islamic-card mb-4">
                <div class="card-body p-4">
                    <div class="section-title">
                        <i class="bi bi-info-circle me-1"></i> Informasi Produk
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Produk</label>
                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $product->name) }}"
                               required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror"
                                required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="form-label fw-semibold">Deskripsi Produk</label>
                        <textarea name="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            {{-- HARGA & STOK --}}
            <div class="card islamic-card mb-4">
                <div class="card-body p-4">
                    <div class="section-title">
                        <i class="bi bi-cash-stack me-1"></i> Harga & Stok
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Harga</label>
                            <input type="number"
                                   name="price"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $product->price) }}"
                                   required>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Harga Diskon</label>
                            <input type="number"
                                   name="discount_price"
                                   class="form-control @error('discount_price') is-invalid @enderror"
                                   value="{{ old('discount_price', $product->discount_price) }}">
                            @error('discount_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Stok</label>
                            <input type="number"
                                   name="stock"
                                   class="form-control @error('stock') is-invalid @enderror"
                                   value="{{ old('stock', $product->stock) }}"
                                   required>
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Berat (gram)</label>
                        <input type="number"
                               name="weight"
                               class="form-control @error('weight') is-invalid @enderror"
                               value="{{ old('weight', $product->weight) }}"
                               required>
                        @error('weight') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            {{-- GAMBAR --}}
            <div class="card islamic-card mb-4">
                <div class="card-body p-4">
                    <div class="section-title">
                        <i class="bi bi-images me-1"></i> Gambar Produk
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Tambah Gambar Baru</label>
                        <input type="file" name="images[]" class="form-control" multiple>
                        <small class="text-muted">Upload untuk menambahkan gambar baru</small>
                    </div>

                    <div class="row g-3">
                        @foreach($product->images as $image)
                        <div class="col-md-3">
                            <div class="card shadow-sm h-100 border-0">
                                <img src="{{ asset('storage/'.$image->image_path) }}"
                                     class="card-img-top"
                                     style="height:160px;object-fit:cover">

                                <div class="card-body p-2 text-center">
                                    <div class="form-check mb-1">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="primary_image"
                                               value="{{ $image->id }}"
                                               {{ $image->is_primary ? 'checked' : '' }}>
                                        <label class="form-check-label small">
                                            Gambar Utama
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="delete_images[]"
                                               value="{{ $image->id }}">
                                        <label class="form-check-label small text-danger">
                                            Hapus
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- STATUS --}}
            <div class="card islamic-card mb-4">
                <div class="card-body p-4">
                    <div class="section-title">
                        <i class="bi bi-toggle-on me-1"></i> Status Produk
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold">Aktif</label>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="is_featured"
                                       value="1"
                                       {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold">Produk Unggulan</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SUBMIT --}}
            <div class="d-grid mb-5">
                <button class="btn btn-warning btn-lg text-white rounded-pill">
                    <i class="bi bi-save me-1"></i> Update Produk
                </button>
            </div>

            <div class="text-center arabic-note mb-5">
                وَأَحْسِنْ كَمَا أَحْسَنَ اللَّهُ إِلَيْكَ
            </div>

        </form>
    </div>
</div>
@endsection
