@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-md-10 col-12">

            {{-- HEADER --}}
            <div class="mb-4">
                <h2 class="fw-bold mb-1">Profil Saya</h2>
                <p class="text-muted mb-0">
                    Kelola informasi akun, keamanan, dan preferensi Anda
                </p>
            </div>

            {{-- ALERT --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle me-1"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- FOTO PROFIL --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-person-circle text-primary fs-5"></i>
                        <span class="fw-semibold">Foto Profil</span>
                    </div>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-avatar-form')
                </div>
            </div>

            {{-- INFORMASI PROFIL --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-card-text text-primary fs-5"></i>
                        <span class="fw-semibold">Informasi Profil</span>
                    </div>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- PASSWORD --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-shield-lock text-primary fs-5"></i>
                        <span class="fw-semibold">Keamanan Akun</span>
                    </div>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- AKUN TERHUBUNG --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-link-45deg text-primary fs-5"></i>
                        <span class="fw-semibold">Akun Terhubung</span>
                    </div>
                </div>
                <div class="card-body">
                    @include('profile.partials.connected-accounts')
                </div>
            </div>

            {{-- DELETE ACCOUNT --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-danger bg-opacity-10 border-0 py-3">
                    <div class="d-flex align-items-center gap-2 text-danger">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <span class="fw-semibold">Zona Berbahaya</span>
                    </div>
                </div>
                <div class="card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
