{{-- resources/views/admin/categories/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Manajemen Kategori')

@section('content')

<style>
    .islamic-card {
        border-radius: 18px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 100, 60, 0.08);
    }

    .islamic-header {
        background: linear-gradient(135deg, #0f766e, #16a34a);
        color: #fff;
        border-radius: 18px 18px 0 0;
    }

    .islamic-badge {
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .table-islamic th {
        background-color: #f0fdf4;
        color: #065f46;
        font-weight: 600;
        border: none;
    }

    .table-islamic td {
        vertical-align: middle;
        border-color: #ecfdf5;
    }

    .btn-islamic {
        background-color: #16a34a;
        border: none;
        color: white;
    }

    .btn-islamic:hover {
        background-color: #15803d;
        color: white;
    }

    .modal-content {
        border-radius: 16px;
    }

    .form-control,
    .form-check-input {
        border-radius: 10px;
    }
</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card islamic-card mb-4">
                <div class="card-header islamic-header d-flex justify-content-between align-items-center py-3 px-4">
                    <div>
                        <h5 class="mb-0 fw-bold">🌙 Manajemen Kategori</h5>
                        <small class="opacity-75">Kelola kategori produk secara rapi & berkah</small>
                    </div>
                    <button class="btn btn-light btn-sm fw-semibold"
                        data-bs-toggle="modal" data-bs-target="#createModal">
                        <i class="bi bi-plus-circle"></i> Tambah Kategori
                    </button>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-islamic table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Kategori</th>
                                    <th class="text-center">Produk</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $category)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                @if ($category->image)
                                                    <img src="{{ Storage::url($category->image) }}"
                                                        class="rounded-circle me-3"
                                                        width="48" height="48">
                                                @else
                                                    <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center me-3"
                                                        style="width:48px;height:48px;">
                                                        <i class="bi bi-image text-success"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold text-dark">{{ $category->name }}</div>
                                                    <small class="text-muted">{{ $category->slug }}</small>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <span class="islamic-badge bg-info-subtle text-dark">
                                                {{ $category->products_count }} Produk
                                            </span>
                                        </td>

                                        <td class="text-center">
                                            @if ($category->is_active)
                                                <span class="islamic-badge bg-success-subtle text-success">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="islamic-badge bg-secondary-subtle text-secondary">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-outline-warning rounded-circle me-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $category->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Yakin hapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger rounded-circle">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            ✨ Belum ada kategori
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-white py-3">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- CREATE MODAL --}}
    <div class="modal fade" id="createModal" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content"
                action="{{ route('admin.categories.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Tambah Kategori</h5>
                    <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="name" class="form-control"
                            placeholder="Contoh: Pakaian Muslim" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox"
                            name="is_active" value="1" checked>
                        <label class="form-check-label">Aktifkan kategori</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-islamic">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- Tambahan Islami --}}
<div class="text-center mt-4 mb-2 text-muted">
    <small>“فَإِنَّ مَعَ الْعُسْرِ يُسْرًا” – Sesungguhnya bersama kesulitan ada kemudahan (QS. Al-Insyirah: 6)</small>
</div>

@endsection
