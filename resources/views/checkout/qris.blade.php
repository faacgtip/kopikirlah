@extends('layouts.app')
@section('title', 'Pembayaran QRIS')

@section('content')
<div class="container" style="max-width: 680px; margin: 40px auto 70px;">
    <div class="summary-card" style="text-align:center;">
        <span class="badge-status status-{{ $order->status }}" style="font-size:0.85rem; padding:6px 14px; margin-bottom:12px;">
            {{ $order->status === 'Baru' ? 'Menunggu Pembayaran' : 'Status: ' . $order->status }}
        </span>
        <h2 style="font-family:var(--font-serif); font-size:1.8rem; color:var(--primary); margin-bottom:6px;">
            Pembayaran QRIS KopiKirLah
        </h2>
        <p style="color:var(--slate); font-size:0.92rem; margin-bottom:20px;">
            Pesanan <strong>{{ $order->order_code }}</strong> a.n. {{ $order->customer_name }}
        </p>

        <div class="qris-box">
            <div style="font-weight:700; color:var(--primary); font-size:0.95rem; margin-bottom:10px;">
                <i class="fas fa-qrcode"></i> SCAN QRIS UNTUK MEMBAYAR
            </div>

            <svg class="qris-code-img" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                <rect width="100" height="100" fill="#ffffff" />
                <rect x="10" y="10" width="25" height="25" fill="#5A493B" />
                <rect x="15" y="15" width="15" height="15" fill="#ffffff" />
                <rect x="18" y="18" width="9" height="9" fill="#5A493B" />
                <rect x="65" y="10" width="25" height="25" fill="#5A493B" />
                <rect x="70" y="15" width="15" height="15" fill="#ffffff" />
                <rect x="73" y="18" width="9" height="9" fill="#5A493B" />
                <rect x="10" y="65" width="25" height="25" fill="#5A493B" />
                <rect x="15" y="70" width="15" height="15" fill="#ffffff" />
                <rect x="18" y="73" width="9" height="9" fill="#5A493B" />
                <circle cx="50" cy="50" r="10" fill="#5A493B" />
                <rect x="42" y="20" width="8" height="8" fill="#60544D" />
                <rect x="52" y="28" width="8" height="8" fill="#60544D" />
                <rect x="70" y="45" width="12" height="6" fill="#60544D" />
                <rect x="45" y="68" width="14" height="6" fill="#60544D" />
                <rect x="72" y="72" width="14" height="14" fill="#5A493B" />
            </svg>

            <div style="font-size:1.6rem; font-weight:800; color:var(--primary); margin:12px 0 4px;">
                {{ \App\Services\CoffeeAgroService::formatRupiah($order->total) }}
            </div>
            <p style="font-size:0.8rem; color:var(--slate);">
                NMID: ID102026KOPIKIRLAH99 &bull; Berlaku 15 Menit
            </p>
        </div>

        <p style="font-size:0.86rem; color:var(--medium-brown); margin-bottom:24px;">
            Buka aplikasi BCA, Mandiri, GoPay, OVO, Dana, atau ShopeePay Anda, lalu scan kode QRIS di atas untuk menyelesaikan pesanan.
        </p>

        @if ($order->status === 'Baru')
            <form action="{{ route('checkout.confirm', $order) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary btn-block" style="padding:14px; font-size:1rem;">
                    <i class="fas fa-check-circle"></i> Saya Sudah Membayar (Simulasi Sukses)
                </button>
            </form>
        @else
            <a href="{{ route('orders.success', $order) }}" class="btn btn-primary btn-block">
                <i class="fas fa-file-invoice"></i> Lihat Detail &amp; Invoice Pesanan
            </a>
        @endif
    </div>
</div>
@endsection
