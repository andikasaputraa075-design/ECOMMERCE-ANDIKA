@extends('layouts.app')

@section('content')
<div class="container py-5 text-center" style="background-color: #e6f4ea; border-radius: 15px; padding: 60px;">
    <!-- Icon sukses -->
    <i class="bi bi-check-circle display-1 text-success mb-4" style="color: #28a745;"></i>

    <!-- Judul -->
    <h1 class="h3 mb-4 text-success fw-bold" style="color: #2e7d32;">Alhamdulillah, Pembayaran Berhasil!</h1>

    <!-- Pesan -->
    <p class="mb-4" style="color: #1b5e20; font-size: 1.1rem;">
        Terima kasih, pesanan Anda telah berhasil dibayar dan akan segera diproses. <br>
        Semoga Allah memberkahi transaksi Anda dan mempermudah urusan Anda. 🤲
    </p>

    <!-- Tombol detail pesanan -->
    <a href="{{ route('orders.show', $order) }}" class="btn btn-success btn-lg" style="background-color: #43a047; border: none;">
        Lihat Detail Pesanan
    </a>

    <!-- Motivasi Islami tambahan -->
    <p class="mt-4" style="color: #2e7d32; font-style: italic; font-size: 0.9rem;">
        “Sesungguhnya Allah menyukai orang-orang yang bersyukur.” – QS. Al-Baqarah: 172
    </p>
</div>

@endsection
