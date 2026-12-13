@extends('layouts.app')
@section('title', 'Tentang KopiKirLah')

@section('content')
<div class="container" style="max-width: 960px; margin: 40px auto 70px;">
    <div style="text-align:center; margin-bottom: 40px;">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo KopiKirLah" style="height:90px; width:90px; border-radius:50%; border:3px solid var(--primary); margin-bottom:16px;">
        <h1 style="font-family:var(--font-serif); font-size:2.5rem; color:var(--primary); margin-bottom:8px;">
            KopiKirLah
        </h1>
        <p style="color:var(--slate); font-size:1.05rem; max-width:640px; margin:0 auto;">
            Sistem E-Commerce Kopi Agroindustri dengan Manajemen Batch, Grading Mutu Otomatis, Analisis Penjualan, dan Integrasi Dataset Kopi Indonesia.
        </p>
    </div>

    <div class="two-col-grid" style="margin-bottom:40px;">
        <div class="summary-card">
            <h3 style="font-size:1.2rem; color:var(--primary); margin-bottom:12px;">
                <i class="fas fa-seedling"></i> Latar Belakang
            </h3>
            <p style="font-size:0.9rem; color:var(--medium-brown); line-height:1.7;">
                Indonesia merupakan salah satu produsen kopi terbesar dunia. Namun, pengelolaan hasil panen, grading mutu cupping, dan pencatatan stok seringkali terpisah dari toko penjualan. Hal ini memicu inkonsistensi stok dan menyulitkan pembeli melacak keaslian asal batch biji kopi.
            </p>
        </div>

        <div class="summary-card">
            <h3 style="font-size:1.2rem; color:var(--primary); margin-bottom:12px;">
                <i class="fas fa-bullseye"></i> Solusi KopiKirLah
            </h3>
            <p style="font-size:0.9rem; color:var(--medium-brown); line-height:1.7;">
                KopiKirLah menyatukan siklus hulu ke hilir: penerimaan biji hijau (green bean), penilaian cupping otomatis, kalkulasi susut roasting, penjualan katalog online, alokasi stok FIFO, ketertelusuran basis data kopi Nusantara, hingga perhitungan HPP dan laba bersih secara otomatis.
            </p>
        </div>
    </div>

    <!-- DOKUMENTASI SUMBER DATASET (SHEET 3: PANDUAN & SUMBER) -->
    <div class="summary-card" style="margin-bottom:40px; border-left: 6px solid var(--primary);">
        <h3 style="font-size:1.2rem; color:var(--primary); margin-bottom:12px;">
            <i class="fas fa-database"></i> Sumber &amp; Dokumentasi Dataset Kopi Indonesia
        </h3>
        <p style="font-size:0.88rem; color:var(--medium-brown); margin-bottom:16px;">
            Dataset Kopi Indonesia pada website ini memuat <strong>{{ $totalRegions }} daerah kopi</strong> dan <strong>{{ $totalGIs }} produk Indikasi Geografis</strong> yang diimpor ke database MySQL sesuai lembar dokumentasi sumber.
        </p>
        <div style="overflow-x:auto;">
            <table class="custom-table">
                <tbody>
                    @forelse ($metadata as $item)
                        <tr>
                            <th style="width:240px;">{{ $item['key'] }}</th>
                            <td>
                                @if (str_starts_with($item['value'], 'http'))
                                    <a href="{{ $item['value'] }}" target="_blank" rel="noopener noreferrer" style="text-decoration:underline;">{{ $item['value'] }}</a>
                                @else
                                    {{ $item['value'] }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <th>Sumber Utama</th>
                            <td>https://www.barisankopiindonesia.com/single-origin.html (Diakses 8 Desember 2026)</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TIM PENGEMBANG -->
    <div class="summary-card" style="text-align:center; padding:36px 24px; margin-bottom:40px;">
        <span style="font-size:0.85rem; font-weight:700; color:var(--slate); text-transform:uppercase;">Pengembang WEB</span>
        <h2 style="font-family:var(--font-serif); font-size:2rem; color:var(--primary); margin:6px 0 16px;">
            Kelompok 1 — Informatika UNEJ 2026
        </h2>
        <p style="color:var(--medium-brown); font-size:0.92rem; margin-bottom:28px;">
            Program Studi Informatika, Fakultas Ilmu Komputer, Universitas Jember
        </p>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:20px;">
            <div style="background:var(--cream-lighter); border:1.5px solid var(--cream); border-radius:var(--radius-md); padding:24px 16px;">
                <div style="width:60px; height:60px; border-radius:50%; background:var(--primary); color:#FFF; display:flex; align-items:center; justify-content:center; margin:0 auto 12px; font-weight:800; font-size:1.2rem;">Waa</div>
                <h4 style="color:var(--primary); font-size:1rem; margin-bottom:4px;">Youhana Aulia Zahwa</h4>
                <div style="font-size:0.82rem; font-weight:700; color:var(--slate);">NIM: 252410103002</div>
                <p style="font-size:0.78rem; color:var(--medium-brown); margin-top:8px;">Data Analysis &amp; Database Logic</p>
            </div>
            <div style="background:var(--cream-lighter); border:1.5px solid var(--cream); border-radius:var(--radius-md); padding:24px 16px;">
                <div style="width:60px; height:60px; border-radius:50%; background:var(--primary); color:#FFF; display:flex; align-items:center; justify-content:center; margin:0 auto 12px; font-weight:800; font-size:1.2rem;">Rex</div>
                <h4 style="color:var(--primary); font-size:1rem; margin-bottom:4px;">Rismay Viantika Martha Putri</h4>
                <div style="font-size:0.82rem; font-weight:700; color:var(--slate);">NIM: 252410103006</div>
                <p style="font-size:0.78rem; color:var(--medium-brown); margin-top:8px;">Frontend Layout &amp; Fullstack Web &amp; UI/UX Design</p>
            </div>
            <div style="background:var(--cream-lighter); border:1.5px solid var(--cream); border-radius:var(--radius-md); padding:24px 16px;">
                <div style="width:60px; height:60px; border-radius:50%; background:var(--primary); color:#FFF; display:flex; align-items:center; justify-content:center; margin:0 auto 12px; font-weight:800; font-size:1.2rem;">Faa</div>
                <h4 style="color:var(--primary); font-size:1rem; margin-bottom:4px;">Ulfatun Ni’mah</h4>
                <div style="font-size:0.82rem; font-weight:700; color:var(--slate);">NIM: 252410103009</div>
                <p style="font-size:0.78rem; color:var(--medium-brown); margin-top:8px;">Business Flow &amp; Data Testing</p>
            </div>
        </div>
    </div>

    <!-- COLOR PALETTE -->
    <div class="summary-card">
        <h3 style="font-size:1.15rem; color:var(--primary); margin-bottom:14px;">
            <i class="fas fa-palette"></i> Palet Warna Desain Web
        </h3>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap:12px; text-align:center;">
            <div style="padding:14px; background:#5A493B; color:#FFF; border-radius:var(--radius-sm); font-size:0.8rem; font-weight:700;">#5A493B<br><small>Dark Roast</small></div>
            <div style="padding:14px; background:#C8BDB1; color:#333; border-radius:var(--radius-sm); font-size:0.8rem; font-weight:700;">#C8BDB1<br><small>Light Cream</small></div>
            <div style="padding:14px; background:#60544D; color:#FFF; border-radius:var(--radius-sm); font-size:0.8rem; font-weight:700;">#60544D<br><small>Medium Roast</small></div>
            <div style="padding:14px; background:#737C88; color:#FFF; border-radius:var(--radius-sm); font-size:0.8rem; font-weight:700;">#737C88<br><small>Slate Gray</small></div>
            <div style="padding:14px; background:#FFFFFF; color:#333; border:1px solid #CCC; border-radius:var(--radius-sm); font-size:0.8rem; font-weight:700;">#FFFFFF<br><small>Clean White</small></div>
        </div>
    </div>
</div>
@endsection
