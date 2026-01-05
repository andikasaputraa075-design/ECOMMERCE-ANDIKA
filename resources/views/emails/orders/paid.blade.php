<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Dibayar</title>

    {{-- Bootstrap 5 CDN (tidak semua email client mendukung, tapi aman disertakan) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            padding: 24px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="email-container">
    <h4 class="mb-3">
        Halo, {{ $order->user->name }}
    </h4>

    <p>
        Terima kasih! Pembayaran untuk pesanan
        <strong>#{{ $order->order_number }}</strong>
        telah kami terima.
        Kami sedang memproses pesanan Anda.
    </p>

    <table class="table table-bordered mt-4">
        <thead class="table-light">
            <tr>
                <th>Produk</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-end">
                        Rp {{ number_format($item->price, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
            <tr class="table-light fw-bold">
                <td>Total</td>
                <td></td>
                <td class="text-end">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="text-center mt-4">
        <a href="{{ route('orders.show', $order) }}"
           class="btn btn-primary">
            Lihat Detail Pesanan
        </a>
    </div>

    <p class="mt-4">
        Jika ada pertanyaan, silakan balas email ini.
    </p>

    <p class="mb-0">
        Salam,<br>
        <strong>{{ config('app.name') }}</strong>
    </p>
</div>

</body>
</html>
