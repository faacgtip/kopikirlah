@extends('layouts.app')
@section('title', 'Admin - Laporan & Analisis Penjualan')

@section('content')
<div class="container" style="margin: 36px auto 70px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 26px; flex-wrap:wrap; gap:12px;">
        <div>
            <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:var(--primary);">
                <i class="fas fa-chart-line"></i> Laporan Penjualan &amp; Laba Agroindustri
            </h1>
            <p style="color:var(--slate); font-size:0.92rem;">Analisis pendapatan, HPP dari panen &amp; roasting, margin keuntungan per grade dan per produk.</p>
        </div>
        <div style="display:flex; gap:10px;">
            <a href="{{ route('admin.reports.export') }}" class="btn btn-secondary btn-sm"><i class="fas fa-file-csv"></i> Ekspor CSV</a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-receipt"></i> Data Pesanan</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card" style="border-left-color: #2980B9;">
            <div class="stat-label">Total Penjualan</div>
            <div class="stat-val">{{ \App\Services\CoffeeAgroService::formatRupiah($totalPenjualan) }}</div>
            <div style="font-size:0.75rem; color:var(--slate); margin-top:4px;">Seluruh pesanan aktif</div>
        </div>

        <div class="stat-card" style="border-left-color: #E67E22;">
            <div class="stat-label">Total Biaya (HPP)</div>
            <div class="stat-val">{{ \App\Services\CoffeeAgroService::formatRupiah($totalHpp) }}</div>
            <div style="font-size:0.75rem; color:var(--slate); margin-top:4px;">Green bean &amp; susut sangrai</div>
        </div>

        <div class="stat-card" style="border-left-color: #27AE60;">
            <div class="stat-label">Laba Bersih</div>
            <div class="stat-val" style="color:#27AE60;">{{ \App\Services\CoffeeAgroService::formatRupiah($labaBersih) }}</div>
            <div style="font-size:0.75rem; color:var(--slate); margin-top:4px;">Margin ~ {{ $totalPenjualan > 0 ? round(($labaBersih / $totalPenjualan) * 100) : 0 }}%</div>
        </div>

        <div class="stat-card" style="border-left-color: var(--primary);">
            <div class="stat-label">Pesanan Selesai</div>
            <div class="stat-val">{{ $pesananSelesai }} <span style="font-size:1rem; font-weight:500; color:var(--slate);">/ {{ $totalPesanan }}</span></div>
            <div style="font-size:0.75rem; color:var(--slate); margin-top:4px;">Transaksi tuntas</div>
        </div>
    </div>

    <div class="admin-split-grid">
        <div class="summary-card">
            <h3 style="font-size:1.15rem; color:var(--primary); margin-bottom:16px; border-bottom:1.5px solid var(--cream-light); padding-bottom:8px;">
                <i class="fas fa-chart-bar"></i> Penjualan per Grade Kopi
            </h3>

            @php
                $maxOmzet = max(1, (float) $gradeData->max('total_omzet'));
            @endphp

            <div style="display:flex; flex-direction:column; gap:20px; margin-top:20px;">
                @foreach ($gradeData as $gd)
                    @php
                        $percent = round(($gd->total_omzet / $maxOmzet) * 100);
                        $color = $gd->grade === 'Specialty' ? 'var(--grade-specialty)' : ($gd->grade === 'Premium' ? 'var(--grade-premium)' : 'var(--grade-komersial)');
                    @endphp
                    <div>
                        <div style="display:flex; justify-content:space-between; font-size:0.88rem; margin-bottom:6px;">
                            <strong>{{ $gd->grade }} ({{ $gd->total_qty }} pcs)</strong>
                            <span style="font-weight:700; color:var(--primary);">{{ \App\Services\CoffeeAgroService::formatRupiah($gd->total_omzet) }}</span>
                        </div>
                        <div style="background:var(--cream-light); height:18px; border-radius:var(--radius-full); overflow:hidden;">
                            <div style="width:{{ $percent }}%; height:100%; background:{{ $color }}; border-radius:var(--radius-full);"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top:26px; padding:14px; background:var(--cream-lighter); border-radius:var(--radius-sm); font-size:0.85rem; color:var(--medium-brown);">
                <i class="fas fa-lightbulb" style="color:var(--primary);"></i>
                <strong>Insight Agro:</strong> Biji kopi <strong>Specialty</strong> memberikan kontribusi margin per unit tertinggi karena didukung sertifikasi cupping score &ge; 85.
            </div>
        </div>

        <div class="table-card" style="margin:0;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <h3 style="font-size:1.15rem; color:var(--primary); margin:0;">
                    <i class="fas fa-coins"></i> Laba per Produk Kopi
                </h3>
                <span style="font-size:0.82rem; color:var(--slate);">Periode: <strong>Tahun 2026</strong></span>
            </div>

            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Grade</th>
                        <th>Terjual</th>
                        <th>Pendapatan</th>
                        <th>Est. Laba</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($productData as $pd)
                        @php
                            $prodHpp = round($pd->omzet * 0.48);
                            $prodLaba = $pd->omzet - $prodHpp;
                        @endphp
                        <tr>
                            <td><strong>{{ $pd->product_name }}</strong></td>
                            <td><span class="badge-grade grade-{{ $pd->grade }}" style="position:static; font-size:0.7rem;">{{ $pd->grade }}</span></td>
                            <td style="text-align:center;"><strong>{{ $pd->terjual }}</strong></td>
                            <td>{{ \App\Services\CoffeeAgroService::formatRupiah($pd->omzet) }}</td>
                            <td><strong style="color:#27AE60;">{{ \App\Services\CoffeeAgroService::formatRupiah($prodLaba) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
