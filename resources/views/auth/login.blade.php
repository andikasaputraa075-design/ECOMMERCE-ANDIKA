@extends('layouts.app')

@section('content')
<div class="login-wrapper">

    {{-- Particles Background --}}
    <div id="particles-js"></div>

    <div class="login-card animate__animated animate__fadeInDown">
        {{-- Header --}}
        <div class="login-header text-center">
            <h3 class="mb-1">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْم</h3>
            <p>Silakan login ke akun kamu</p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required
                    autofocus>
                @error('email')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-group mt-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                    placeholder="••••••••" required>
                @error('password')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Remember --}}
            <div class="remember-row">
                <label>
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Ingat saya
                </label>

                @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Lupa password?</a>
                @endif
            </div>

            {{-- Button --}}
            <button class="btn-login">Login</button>

            {{-- Divider --}}
            <div class="divider"><hr>atau<hr></div>

            {{-- Google --}}
            <a href="{{ url('auth/google') }}" class="btn-google">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg">
                Login dengan Google
            </a>

            {{-- Register --}}
            <p class="register-text">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar Sekarang</a>
            </p>
        </form>
    </div>
</div>
@endsection

{{-- CSS --}}
<style>
/* Import Animate.CSS */
@import url('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');

/* Import Arabic font */
@import url('https://fonts.googleapis.com/css2?family=Scheherazade&display=swap');

/* Particles Container */
#particles-js {
    position: fixed;
    width: 100%;
    height: 100%;
    z-index: 0;
    top: 0;
    left: 0;
    background: linear-gradient(135deg, #e0f7fa, #ffffff);
}

/* Wrapper */
.login-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 1;
    font-family: 'Inter', sans-serif;
}

/* Card */
.login-card {
    width: 100%;
    max-width: 420px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.08);
    position: relative;
    z-index: 10;
}

/* Header */
.login-header h3 {
    font-family: 'Scheherazade', serif;
    color: #1f5132;
    font-weight: 700;
    animation: pulse 2s infinite;
}
.login-header p {
    color: #4b5563;
    font-size: 14px;
}

/* Form */
.form-control {
    border-radius: 12px;
    padding: 12px 14px;
    border: 1px solid #cbd5e1;
    transition: all .3s;
}
.form-control:focus {
    border-color: #34d399;
    box-shadow: 0 0 0 3px rgba(52,211,153,.25);
}

/* Remember */
.remember-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 14px;
    margin: 15px 0;
}
.remember-row a {
    color: #34d399;
    text-decoration: none;
}

/* Login Button */
.btn-login {
    width: 100%;
    border: none;
    padding: 12px;
    border-radius: 14px;
    background: linear-gradient(135deg, #34d399, #10b981);
    color: #fff;
    font-weight: 600;
    font-size: 16px;
    transition: .3s;
}
.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(52,211,153,.4);
}

/* Divider */
.divider {
    text-align: center;
    margin: 20px 0;
    font-size: 13px;
    color: #6b7280;
}
.divider hr {
    display: inline-block;
    width: 35%;
    border-color: #d1d5db;
}

/* Google Button */
.btn-google {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    border: 1px solid #d1d5db;
    padding: 11px;
    border-radius: 14px;
    text-decoration: none;
    color: #374151;
    font-weight: 500;
    transition: .3s;
}
.btn-google img {
    width: 18px;
}
.btn-google:hover {
    background: #f0fdf4;
    border-color: #34d399;
}

/* Register */
.register-text {
    margin-top: 20px;
    text-align: center;
    font-size: 14px;
}
.register-text a {
    color: #34d399;
    font-weight: 600;
    text-decoration: none;
}

/* Pulse Animation */
@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.05); opacity: 0.7; }
    100% { transform: scale(1); opacity: 1; }
}
</style>

{{-- Particles JS --}}
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script>
particlesJS('particles-js', {
  particles: {
    number: { value: 60 },
    color: { value: ["#34d399", "#10b981", "#6ee7b7"] },
    shape: { type: "circle" },
    opacity: { value: 0.5 },
    size: { value: 3 },
    line_linked: { enable: true, distance: 120, color: "#34d399", opacity: 0.25, width: 1 },
    move: { enable: true, speed: 2 }
  },
  interactivity: {
    detect_on: "canvas",
    events: { onhover: { enable: true, mode: "grab" } }
  },
  retina_detect: true
});
</script>
