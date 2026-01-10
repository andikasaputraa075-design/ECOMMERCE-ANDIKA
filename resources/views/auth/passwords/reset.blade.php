@extends('layouts.app')

@section('content')
<div class="reset-wrapper">

    {{-- Background Partikel Islami --}}
    <div id="particles-reset"></div>

    <div class="reset-card animate__animated animate__fadeInDown">
        {{-- Tombol Kembali --}}
        <div class="mb-3 text-start">
            <a href="{{ route('login') }}" class="btn-back">
                &larr; Kembali ke Login
            </a>
        </div>

        {{-- Header --}}
        <div class="text-center mb-4">
            <h3 class="header-text">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْم</h3>
            <p class="text-muted">Silakan reset password akun kamu</p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input id="email" type="email" class="form-control form-input @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autofocus>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input id="password" type="password" class="form-control form-input @error('password') is-invalid @enderror" name="password" required>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input id="password-confirm" type="password" class="form-control form-input" name="password_confirmation" required>
            </div>

            {{-- Submit --}}
            <div class="d-grid mt-3">
                <button type="submit" class="btn btn-reset">
                    Reset Password
                </button>
            </div>
        </form>
    </div>
</div>

{{-- CSS --}}
<style>
@import url('https://fonts.googleapis.com/css2?family=Scheherazade&display=swap');
@import url('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');

/* Background */
#particles-reset {
    position: fixed;
    width: 100%;
    height: 100%;
    top: 0; left: 0;
    z-index: 0;
    background: linear-gradient(135deg, #e8f5e9, #ffffff);
}

/* Wrapper */
.reset-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 1;
    font-family: 'Inter', sans-serif;
    padding: 20px;
}

/* Card */
.reset-card {
    width: 100%;
    max-width: 480px;
    background: rgba(255,255,255,0.95);
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.08);
    position: relative;
    z-index: 10;
}

/* Header */
.header-text {
    font-family: 'Scheherazade', serif;
    color: #1b5e20;
    font-size: 28px;
    font-weight: bold;
    animation: pulse 2s infinite;
}
.text-muted {
    font-size: 14px;
    color: #4b5563;
}

/* Form Inputs */
.form-input {
    border-radius: 12px;
    border: 1px solid #c8e6c9;
    padding: 12px;
    transition: all 0.3s;
}
.form-input:focus {
    border-color: #43a047;
    box-shadow: 0 0 0 3px rgba(67,160,71,0.2);
}

/* Buttons */
.btn-reset {
    background: linear-gradient(135deg, #66bb6a, #2e7d32);
    color: #fff;
    border: none;
    border-radius: 15px;
    padding: 12px;
    font-weight: 600;
    transition: all 0.3s;
}
.btn-reset:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(46,125,50,0.4);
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

/* Pulse animation */
@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.05); opacity: 0.7; }
    100% { transform: scale(1); opacity: 1; }
}
</style>

{{-- Particles JS --}}
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script>
particlesJS('particles-reset', {
  particles: {
    number: { value: 50 },
    color: { value: ["#43a047", "#66bb6a", "#a5d6a7"] },
    shape: { type: "circle" },
    opacity: { value: 0.5 },
    size: { value: 4 },
    line_linked: { enable: true, distance: 120, color: "#43a047", opacity: 0.2, width: 1 },
    move: { enable: true, speed: 2 }
  },
  interactivity: {
    detect_on: "canvas",
    events: { onhover: { enable: true, mode: "grab" } }
  },
  retina_detect: true
});
</script>
@endsection
