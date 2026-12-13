@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <div class="hero-grid">
            <div>
                <span class="hero-tag"><i class="fas fa-leaf"></i> Kopi Murni Agroindustri Nusantara</span>
                <h1 class="hero-title">One Pause.<br>One Cup Of Coffee.</h1>
                <p class="hero-desc">
                    Nikmati kopi pilihan langsung dari kebun agroindustri Indonesia. Setiap kemasan memiliki transparansi skor cupping, grade mutu terstandar, ketertelusuran batch panen, dan basis data kopi Nusantara.
                </p>
                <div style="display:flex; gap:14px; flex-wrap:wrap;">
                    <a href="{{ route('catalog.index') }}" class="btn btn-secondary"><i class="fas fa-coffee"></i> Jelajahi Katalog</a>
                    <a href="{{ route('nusantara.regions') }}" class="btn btn-outline" style="border-color:#FFF; color:#FFF;"><i class="fas fa-map-marked-alt"></i> Eksplorasi Kopi Nusantara</a>
                    <a href="{{ route('traceability.index') }}" class="btn btn-outline" style="border-color:#FFF; color:#FFF;"><i class="fas fa-qrcode"></i> Lacak Batch</a>
                </div>
            </div>
            <div class="hero-img-wrap">
                <img src="{{ asset('assets/images/products/hero-cup.jpg') }}" alt="Kopi Kirlah Cup" class="hero-cup-img" onerror="this.src='{{ asset('assets/images/products/kopikirlah-product-mockup.jpg') }}'">
            </div>
        </div>
    </div>
</section>

<!-- KEUNGGULAN AGROINDUSTRI (3 PILAR) -->
<section style="padding: 40px 0; background: var(--white); border-bottom: 1.5px solid var(--cream);">
    <div class="container">
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px;">
            <div style="display:flex; gap:16px; align-items:flex-start;">
                <div style="background:var(--cream-light); color:var(--primary); width:50px; height:50px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.3rem; flex-shrink:0;">
                    <i class="fas fa-award"></i>
                </div>
                <div>
                    <h4 style="font-size:1.05rem; margin-bottom:4px; color:var(--primary);">Standar Mutu Cupping SCAA</h4>
                    <p style="font-size:0.86rem; color:var(--medium-brown);">Grading otomatis Specialty (&ge;85), Premium (&ge;80), dan Komersial dari {{ $totalBatch }} batch terdata.</p>
                </div>
            </div>

            <div style="display:flex; gap:16px; align-items:flex-start;">
                <div style="background:var(--cream-light); color:var(--primary); width:50px; height:50px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.3rem; flex-shrink:0;">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
                <div>
                    <h4 style="font-size:1.05rem; margin-bottom:4px; color:var(--primary);">Manajemen Batch &amp; Stok</h4>
                    <p style="font-size:0.86rem; color:var(--medium-brown);">Alokasi otomatis dari stok tertua ({{ number_format($totalStokKg, 1) }} kg tersedia) untuk menjamin kesegaran sangrai.</p>
                </div>
            </div>

            <div style="display:flex; gap:16px; align-items:flex-start;">
                <div style="background:var(--cream-light); color:var(--primary); width:50px; height:50px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.3rem; flex-shrink:0;">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div>
                    <h4 style="font-size:1.05rem; margin-bottom:4px; color:var(--primary);">Basis Data Kopi Indonesia</h4>
                    <p style="font-size:0.86rem; color:var(--medium-brown);">Terintegrasi {{ $totalRegions }} daerah kopi Nusantara dan {{ $totalGIs }} entri Indikasi Geografis terdaftar.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PRODUK PILIHAN -->
<section style="padding: 50px 0;">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom: 30px; flex-wrap:wrap; gap:12px;">
            <div>
                <span style="font-size:0.85rem; font-weight:700; color:var(--slate); text-transform:uppercase;">Koleksi Terbaik</span>
                <h2 style="font-family:var(--font-serif); font-size:2rem; color:var(--primary);">Produk Pilihan Hari Ini</h2>
            </div>
            <a href="{{ route('catalog.index') }}" class="btn btn-outline btn-sm">Lihat Semua Kopi <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="product-grid">
            @foreach ($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>

<!-- HIGHLIGHT DATASET KOPI INDONESIA -->
<section style="padding: 45px 0 60px; background: var(--white); border-top: 1.5px solid var(--cream);">
    <div class="container">
        <div class="two-col-grid" style="align-items:center;">
            <div>
                <span style="font-size:0.82rem; font-weight:700; color:var(--slate); text-transform:uppercase;">Atlas Kopi Indonesia</span>
                <h2 style="font-family:var(--font-serif); font-size:2rem; color:var(--primary); margin:6px 0 12px;">Kenali Keragaman Kopi Nusantara &amp; Indikasi Geografis</h2>
                <p style="color:var(--medium-brown); font-size:0.94rem; margin-bottom:20px;">
                    Telusuri {{ $totalRegions }} daerah penghasil kopi Arabika, Robusta, dan Liberika di seluruh Indonesia, lengkap dengan direktori {{ $totalGIs }} produk Indikasi Geografis serta statistik persebarannya.
                </p>
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <a href="{{ route('nusantara.regions') }}" class="btn btn-primary btn-sm"><i class="fas fa-compass"></i> Jelajahi 25 Daerah Kopi</a>
                    <a href="{{ route('nusantara.gi') }}" class="btn btn-secondary btn-sm"><i class="fas fa-certificate"></i> Direktori 44 IG</a>
                    <a href="{{ route('nusantara.statistics') }}" class="btn btn-outline btn-sm"><i class="fas fa-chart-bar"></i> Statistik &amp; Peta</a>
                </div>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
                <div class="stat-card">
                    <div class="stat-label">Daerah Kopi</div>
                    <div class="stat-val">{{ $totalRegions }}</div>
                    <div style="font-size:0.78rem; color:var(--slate);">Kurasi Atlas Nusantara</div>
                </div>
                <div class="stat-card" style="border-left-color:#27AE60;">
                    <div class="stat-label">Indikasi Geografis</div>
                    <div class="stat-val" style="color:#27AE60;">{{ $totalGIs }}</div>
                    <div style="font-size:0.78rem; color:var(--slate);">Entri Terdaftar</div>
                </div>
                <div class="stat-card" style="border-left-color:#B8860B;">
                    <div class="stat-label">Batch Aktif</div>
                    <div class="stat-val" style="color:#B8860B;">{{ $totalBatch }}</div>
                    <div style="font-size:0.78rem; color:var(--slate);">Terpantau QC Cupping</div>
                </div>
                <div class="stat-card" style="border-left-color:#2E6B9E;">
                    <div class="stat-label">Stok Tersedia</div>
                    <div class="stat-val" style="color:#2E6B9E;">{{ number_format($totalStokKg, 0) }} <span style="font-size:1rem;">kg</span></div>
                    <div style="font-size:0.78rem; color:var(--slate);">Siap Alokasi FIFO</div>
                </div>
            </div>
        </div>

        <div style="margin-top: 32px;">
            @include('partials.indonesia-map', ['regions' => $allRegions])
        </div>
    </div>
</section>
@endsection
