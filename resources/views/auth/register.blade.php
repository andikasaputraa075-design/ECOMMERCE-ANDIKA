@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card register-card animate__animated animate__fadeInUp">

                {{-- Tombol Kembali --}}
                <div class="text-start mb-3">
                    <a href="{{ route('login') }}" class="btn btn-back">
                        &larr; Kembali ke Login
                    </a>
                </div>

                <div class="card-header text-center text-success fw-bold fs-4">
                    {{ __('Register') }}
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>
                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control form-input @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>
                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control form-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>
                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control form-input @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>
                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control form-input" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-register">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>

                        {{-- Divider --}}
                        <div class="position-relative my-4">
                            <hr class="divider-line" />
                            <span class="divider-text">atau daftar dengan</span>
                        </div>

                        {{-- Google --}}
                        <div class="d-grid gap-2">
                            <a href="{{ route('auth.google') }}" class="btn btn-google btn-lg">
                                <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="google-icon me-2">
                                Daftar dengan Google
                            </a>
                        </div>

                        {{-- Login link --}}
                        <p class="mt-4 text-center mb-0">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">
                                Login
                            </a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CSS Tambahan --}}
<style>
@import url('https://fonts.googleapis.com/css2?family=Scheherazade&display=swap');
@import url('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');

/* Card */
.register-card {
    border-radius: 20px;
    border: none;
    box-shadow: 0 10px 40px rgba(0,128,0,0.15);
    padding: 30px;
    background: linear-gradient(to bottom right, #f1f8e9, #e8f5e9);
}

/* Tombol Kembali */
.btn-back {
    background: transparent;
    color: #2e7d32;
    border: 1px solid #a5d6a7;
    padding: 6px 12px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s;
}
.btn-back:hover {
    background: #c8e6c9;
    color: #1b5e20;
}

/* Header */
.card-header {
    font-family: 'Scheherazade', serif;
    background: none;
    border-bottom: none;
}

/* Form Inputs */
.form-input {
    border-radius: 12px;
    border: 1px solid #c8e6c9;
    padding: 10px 14px;
    transition: all 0.3s;
}
.form-input:focus {
    border-color: #43a047;
    box-shadow: 0 0 0 3px rgba(67,160,71,0.2);
}

/* Button */
.btn-register {
    background: linear-gradient(135deg, #66bb6a, #2e7d32);
    color: #fff;
    border-radius: 15px;
    border: none;
    font-weight: 600;
    padding: 10px;
    width: 100%;
    transition: all 0.3s;
}
.btn-register:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(46,125,50,0.4);
}

/* Divider */
.divider-line {
    border-color: #a5d6a7;
}
.divider-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: #f1f8e9;
    padding: 0 12px;
    color: #388e3c;
    font-size: 13px;
}

/* Google Button */
.btn-google {
    border-radius: 12px;
    border: 1px solid #c8e6c9;
    background: #fff;
    color: #2e7d32;
    font-weight: 500;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: 0.3s;
}
.btn-google:hover {
    background: #e8f5e9;
    box-shadow: 0 5px 15px rgba(46,125,50,0.2);
}
.google-icon {
    width: 20px;
    height: 20px;
}

/* Text Links */
.text-success:hover {
    color: #1b5e20 !important;
    text-decoration: underline;
}
</style>
@endsection
