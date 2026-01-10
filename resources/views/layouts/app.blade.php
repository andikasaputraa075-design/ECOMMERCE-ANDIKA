<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Toko online') - {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'Toko online terpercaya dengan produk berkualitas')">

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Custom Styles Hijau -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #e8f5e9; /* Hijau lembut */
            color: #1b5e20;
        }

        a {
            transition: all 0.3s;
        }

        a:hover {
            text-decoration: none;
            color: #388e3c;
        }

        .btn-primary {
            background-color: #4caf50;
            border-color: #4caf50;
        }

        .btn-primary:hover {
            background-color: #388e3c;
            border-color: #2e7d32;
        }

        .navbar, .footer {
            background-color: #2e7d32;
        }

        .navbar a, .footer a {
            color: #ffffff;
        }

        .navbar a:hover, .footer a:hover {
            color: #c8e6c9;
        }

        /* Wishlist Button Hover */
        .wishlist-btn i {
            transition: transform 0.3s;
        }
        .wishlist-btn i:hover {
            transform: scale(1.2);
        }

        /* Toast Custom */
        .toast-success {
            background-color: #66bb6a;
            color: #fff;
        }
        .toast-error {
            background-color: #e53935;
            color: #fff;
        }
    </style>

    @stack('scripts')
    @stack('styles')
</head>
<body>
    @include('partials.navbar')

    <div class="container mt-3">
        @include('partials.flash-messages')
    </div>

    <main class="min-vh-100">
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
    <script>
        /**
         * Fungsi AJAX untuk Toggle Wishlist
         */
        async function toggleWishlist(productId) {
            try {
                const token = document.querySelector('meta[name="csrf-token"]').content;
                const response = await fetch(`/wishlist/toggle/${productId}`, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": token,
                    },
                });

                if (response.status === 401) {
                    window.location.href = "/login";
                    return;
                }

                const data = await response.json();

                if (data.status === "success") {
                    updateWishlistUI(productId, data.added);
                    updateWishlistCounter(data.count);
                    showToast(data.message, "success");
                }
            } catch (error) {
                console.error("Error:", error);
                showToast("Terjadi kesalahan sistem.", "error");
            }
        }

        function updateWishlistUI(productId, isAdded) {
            const buttons = document.querySelectorAll(`.wishlist-btn-${productId}`);
            buttons.forEach((btn) => {
                const icon = btn.querySelector("i");
                if (isAdded) {
                    icon.classList.remove("bi-heart", "text-secondary");
                    icon.classList.add("bi-heart-fill", "text-danger");
                } else {
                    icon.classList.remove("bi-heart-fill", "text-danger");
                    icon.classList.add("bi-heart", "text-secondary");
                }
            });
        }

        function updateWishlistCounter(count) {
            const badge = document.getElementById("wishlist-count");
            if (badge) {
                badge.innerText = count;
                badge.style.display = count > 0 ? "inline-block" : "none";
            }
        }

        function showToast(message, type = "success") {
            // Simple toast implementation
            const toast = document.createElement("div");
            toast.className = `toast ${type === "success" ? 'toast-success' : 'toast-error'} position-fixed bottom-0 end-0 m-3 p-2 rounded shadow`;
            toast.innerText = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
    </script>
</body>
</html>
