@extends('layouts.app')

@section('content')
<div class="login-wrapper">

    {{-- Particles Background --}}
    <div id="particles-bg"></div>

    {{-- Login Card --}}
    <div class="login-card animate__animated animate__fadeInDown">
        {{-- Header --}}
        <div class="login-header text-center">
            <h2 class="mb-1">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْم</h2>
            <p class="mb-0">Silakan masuk untuk mengelola akun Anda</p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="form-group mt-3">
                <input type="email" name="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="Email Anda" required autofocus>
                @error('email')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-group mt-3">
                <input type="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Password" required>
                @error('password')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Remember & Forgot --}}
            <div class="remember-row mt-2">
                <label>
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Ingat saya
                </label>
                @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Lupa password?</a>
                @endif
            </div>

            {{-- Login Button --}}
            <button class="btn-login mt-3">Masuk</button>

            {{-- Divider --}}
            <div class="divider"><hr><span>atau</span><hr></div>

            {{-- Register --}}
            <p class="register-text mt-2 text-center">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar Sekarang</a>
            </p>
        </form>
    </div>
</div>
@endsection

<style>
@import url('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');
@import url('https://fonts.googleapis.com/css2?family=Scheherazade&display=swap');

/* Background */
#particles-bg {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: linear-gradient(145deg, #e8f5e9, #a5d6a7);
    z-index: 0;
}

/* Wrapper */
.login-wrapper {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Inter', sans-serif;
    position: relative;
    z-index: 1;
}

/* Card */
.login-card {
    max-width: 400px;
    width: 100%;
    background: rgba(255,255,255,0.9);
    padding: 40px 30px;
    border-radius: 25px;
    box-shadow: 0 15px 50px rgba(0,0,0,0.1);
    position: relative;
    z-index: 10;
}

/* Header */
.login-header h2 {
    font-family: 'Scheherazade', serif;
    color: #1b5e20;
    font-size: 24px;
    margin-bottom: 5px;
    font-weight: 700;
}
.login-header p {
    color: #2e7d32;
    font-size: 14px;
}

/* Form */
.form-control {
    width: 100%;
    border-radius: 12px;
    border: 1px solid #c8e6c9;
    padding: 12px 15px;
    margin-bottom: 8px;
    transition: all 0.3s;
}
.form-control:focus {
    border-color: #43a047;
    box-shadow: 0 0 0 3px rgba(67,160,71,0.25);
}

/* Remember */
.remember-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
}
.remember-row a {
    color: #388e3c;
    text-decoration: none;
}

/* Button */
.btn-login {
    width: 100%;
    background: linear-gradient(135deg, #43a047, #1b5e20);
    color: #fff;
    padding: 12px;
    border-radius: 15px;
    border: none;
    font-weight: 600;
    font-size: 15px;
    transition: all 0.3s;
}
.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(30,120,50,0.4);
}

/* Divider */
.divider {
    display: flex;
    align-items: center;
    text-align: center;
    font-size: 12px;
    color: #2e7d32;
    margin: 18px 0;
}
.divider hr {
    flex: 1;
    border-color: #a5d6a7;
}
.divider span {
    margin: 0 10px;
}

/* Register */
.register-text a {
    color: #2e7d32;
    font-weight: 600;
    text-decoration: none;
}
.register-text a:hover {
    text-decoration: underline;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script>
particlesJS('particles-bg', {
  particles: {
    number: { value: 80, density: { enable: true, value_area: 800 } },
    color: { value: ["#a5d6a7","#66bb6a","#2e7d32"] },
    shape: { type: "circle" },
    opacity: { value: 0.5 },
    size: { value: 3, random: true },
    line_linked: { enable: false },
    move: { enable: true, speed: 1.5, direction: "top", out_mode: "out" }
  },
  interactivity: {
    detect_on: "canvas",
    events: {
      onhover: { enable: true, mode: "repulse" },
      onclick: { enable: true, mode: "push" }
    }
  },
  retina_detect: true
});
</script>
