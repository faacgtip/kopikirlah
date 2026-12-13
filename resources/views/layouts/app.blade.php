@php
    $user = auth()->user();
    $isAdminArea = request()->routeIs('admin.*');
    $cart = session('cart', []);
    $cartCount = array_sum(array_column($cart, 'qty'));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') — KopiKirLah Agroindustri</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @vite(['resources/js/app.js'])
    @stack('styles')
</head>
<body>

<nav class="navbar">
    <div class="container nav-wrap" style="gap:16px;">
        <a href="{{ $isAdminArea ? route('admin.dashboard') : route('home') }}" class="brand-logo-wrap">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo KopiKirLah" class="nav-brand-img">
            <span class="brand-text-name">KopiKirLah</span>
        </a>

        <ul class="nav-menu" style="flex-wrap:wrap; justify-content:center;">
            @if ($isAdminArea && $user?->isAdmin())
                <li><a href="{{ route('admin.dashboard') }}" class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge-high"></i> Dashboard</a></li>
                <li><a href="{{ route('admin.batches.index') }}" class="nav-item-link {{ request()->routeIs('admin.batches.*') ? 'active' : '' }}"><i class="fas fa-boxes-stacked"></i> Batch &amp; Stok</a></li>
                <li><a href="{{ route('admin.products.index') }}" class="nav-item-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="fas fa-box-open"></i> Kelola Produk</a></li>
                <li><a href="{{ route('admin.orders.index') }}" class="nav-item-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="fas fa-clipboard-list"></i> Pesanan</a></li>
                <li><a href="{{ route('admin.reports.index') }}" class="nav-item-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="fas fa-chart-line"></i> Laporan</a></li>
                <li><a href="{{ route('home') }}" class="nav-item-link"><i class="fas fa-store"></i> Lihat Toko</a></li>
            @else
                <li><a href="{{ route('home') }}" class="nav-item-link {{ request()->routeIs('home') ? 'active' : '' }}"><i class="fas fa-home"></i> Beranda</a></li>
                <li><a href="{{ route('catalog.index') }}" class="nav-item-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}"><i class="fas fa-coffee"></i> Katalog</a></li>
                <li><a href="{{ route('nusantara.regions') }}" class="nav-item-link {{ request()->routeIs('nusantara.regions*') ? 'active' : '' }}"><i class="fas fa-map-marked-alt"></i> Kopi Nusantara</a></li>
                <li><a href="{{ route('nusantara.gi') }}" class="nav-item-link {{ request()->routeIs('nusantara.gi') ? 'active' : '' }}"><i class="fas fa-certificate"></i> Indikasi Geografis</a></li>
                <li><a href="{{ route('nusantara.statistics') }}" class="nav-item-link {{ request()->routeIs('nusantara.statistics') ? 'active' : '' }}"><i class="fas fa-chart-pie"></i> Statistik</a></li>
                <li><a href="{{ route('traceability.index') }}" class="nav-item-link {{ request()->routeIs('traceability.*') ? 'active' : '' }}"><i class="fas fa-search-location"></i> Lacak Batch</a></li>
                <li><a href="{{ route('orders.mine') }}" class="nav-item-link {{ request()->routeIs('orders.mine') ? 'active' : '' }}"><i class="fas fa-receipt"></i> Pesanan</a></li>
                <li><a href="{{ route('about') }}" class="nav-item-link {{ request()->routeIs('about') ? 'active' : '' }}"><i class="fas fa-info-circle"></i> Tentang</a></li>
            @endif
        </ul>

        <div class="nav-actions">
            @auth
                @if ($user->isAdmin() && ! $isAdminArea)
                    <a href="{{ route('admin.dashboard') }}" class="role-badge-pill" title="Buka Panel Admin">
                        <i class="fas fa-user-shield"></i>
                        <span>Panel Admin</span>
                    </a>
                @elseif ($user->isAdmin())
                    <span class="role-badge-pill" style="cursor:default;">
                        <i class="fas fa-user-shield"></i> Admin
                    </span>
                @else
                    <span class="role-badge-pill" style="cursor:default;">
                        <i class="fas fa-user"></i> {{ \Illuminate\Support\Str::limit($user->name, 14) }}
                    </span>
                @endif

                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm" title="Keluar">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="role-badge-pill" title="Masuk ke Akun">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </a>
            @endauth

            @if (! $isAdminArea)
                <a href="{{ route('cart.index') }}" class="cart-btn-pill">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Keranjang</span>
                    <span class="cart-count">{{ $cartCount }}</span>
                </a>
            @endif
        </div>
    </div>
</nav>

@if (session('success') || session('error') || session('warning') || $errors->any())
    <div class="container" style="margin-top: 20px;">
        @if (session('success'))
            <div class="alert-box alert-success">
                <i class="fas fa-check-circle"></i> <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="alert-box alert-error">
                <i class="fas fa-exclamation-circle"></i> <span>{{ session('error') }}</span>
            </div>
        @endif
        @if (session('warning'))
            <div class="alert-box alert-warning">
                <i class="fas fa-exclamation-triangle"></i> <span>{{ session('warning') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert-box alert-error" style="flex-direction:column; align-items:flex-start;">
                <div><i class="fas fa-exclamation-circle"></i> <strong>Periksa kembali input Anda:</strong></div>
                <ul style="margin-left:20px; font-weight:500;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif

@yield('content')

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo KopiKirLah" style="height:38px; width:38px; border-radius:50%; background:#fff;">
                    <h3 style="color:#FFF; font-family:var(--font-serif); font-size:1.35rem;">KopiKirLah</h3>
                </div>
                <p style="font-size:0.86rem; color:var(--cream); line-height:1.6;">
                    Sistem pemesanan &amp; penjualan kopi agroindustri terintegrasi dengan pengelolaan batch hasil panen, grading mutu cupping, stok, analisis laba-rugi, dan basis data Kopi Nusantara.
                </p>
            </div>
            <div>
                <h4 class="footer-title">Navigasi</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('catalog.index') }}">Katalog Kopi</a></li>
                    <li><a href="{{ route('nusantara.regions') }}">Eksplorasi Kopi Nusantara</a></li>
                    <li><a href="{{ route('nusantara.gi') }}">Direktori Indikasi Geografis</a></li>
                    <li><a href="{{ route('nusantara.statistics') }}">Statistik Kopi Indonesia</a></li>
                    <li><a href="{{ route('traceability.index') }}">Lacak Mutu Batch</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Kategori Mutu</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('catalog.index', ['grade' => 'Specialty']) }}">Specialty Grade (&ge; 85)</a></li>
                    <li><a href="{{ route('catalog.index', ['grade' => 'Premium']) }}">Premium Grade (80 - 84)</a></li>
                    <li><a href="{{ route('catalog.index', ['grade' => 'Komersial']) }}">Komersial Grade (&lt; 80)</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Kelompok 1 Pemrograman Fungsional</h4>
                <p style="font-size:0.84rem; color:var(--cream); margin-bottom:8px;">
                    Informatika Universitas Jember 2026
                </p>
                <ul class="footer-links" style="font-size:0.82rem;">
                    <li>Youhana Aulia Zahwa (252410103002)</li>
                    <li>Rismay Viantika Martha P. (252410103006)</li>
                    <li>Ulfatun Ni’mah (252410103009)</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 KopiKirLah Agroindustri — Framework Laravel &amp; MySQL. Sumber dataset kopi: Barisan Kopi Indonesia.
        </div>
    </div>
</footer>

@stack('scripts')
</body>
</html>
