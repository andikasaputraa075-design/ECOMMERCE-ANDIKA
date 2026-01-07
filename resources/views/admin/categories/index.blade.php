@extends('layouts.admin')

@section('title', 'Manajemen Kategori')

@push('styles')
<style>
    .bi {
        font-family: bootstrap-icons !important;
        font-style: normal;
    }

    /* CARD */
    .card-header-title {
        font-size: 1.1rem;
        font-weight: 700;
    }

    /* TABLE */
    table thead th {
        font-size: .75rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: #6c757d;
    }

    .category-thumb {
        width: 48px;
        height: 48px;
        object-fit: cover;
    }

    /* STATUS BADGE */
    .badge-soft-success {
        background: rgba(25,135,84,.1);
        color: #198754;
    }

    .badge-soft-secondary {
        background: rgba(108,117,125,.1);
        color: #6c757d;
    }

    .badge-soft-info {
        background: rgba(13,110,253,.1);
        color: #0d6efd;
    }

    /* MODAL ANIMATION */
    .modal.fade .modal-dialog {
        transform: translateY(30px);
        transition: .25s ease;
    }

    .modal.show .modal-dialog {
        transform: translateY(0);
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">

        {{-- FLASH MESSAGE --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="card border-0 shadow-sm mb-4">

            {{-- HEADER --}}
            <div class="card-header bg-white border-0 px-4 py-4 d-flex justify-content-between align-items-center">
                <div>
                    <div class="card-header-title">Manajemen Kategori</div>
                    <small class="text-muted">Kelola data kategori produk</small>
                </div>

                <button class="btn btn-primary rounded-pill px-4"
                        data-bs-toggle="modal"
                        data-bs-target="#createModal">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                </button>
            </div>

            {{-- TABLE --}}
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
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
                                    <div class="d-flex align-items-center gap-3">
                                        @if($category->image)
                                            <img src="{{ Storage::url($category->image) }}"
                                                 class="rounded-circle category-thumb border">
                                        @else
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                 style="width:48px;height:48px">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold">{{ $category->name }}</div>
                                            <small class="text-muted">{{ $category->slug }}</small>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <span class="badge badge-soft-info px-3 py-2">
                                        {{ $category->products_count }} Produk
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if($category->is_active)
                                        <span class="badge badge-soft-success px-3 py-2">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge badge-soft-secondary px-3 py-2">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $category->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <form action="{{ route('admin.categories.destroy', $category) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder-x fs-3 d-block mb-2"></i>
                                    Belum ada kategori
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- FOOTER --}}
            <div class="card-footer bg-white border-0 px-4 py-3">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</div>

{{-- ================= EDIT MODAL ================= --}}
@foreach($categories as $category)
<div class="modal fade" id="editModal{{ $category->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0 shadow rounded-4"
              action="{{ route('admin.categories.update', $category) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="modal-header border-0">
                <h5 class="fw-bold mb-0">Edit Kategori</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ $category->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input"
                           type="checkbox"
                           name="is_active"
                           value="1"
                           {{ $category->is_active ? 'checked' : '' }}>
                    <label class="form-check-label">Aktif</label>
                </div>
            </div>

            <div class="modal-footer bg-light border-0">
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endforeach

{{-- ================= CREATE MODAL ================= --}}
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0 shadow rounded-4"
              action="{{ route('admin.categories.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="modal-header border-0">
                <h5 class="fw-bold mb-0">Tambah Kategori</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                    <label class="form-check-label">Langsung Aktif</label>
                </div>
            </div>

            <div class="modal-footer bg-light border-0">
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
