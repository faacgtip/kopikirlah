@extends('layouts.app')
@section('title', 'Admin - Dashboard')

@section('content')
<div class="container" style="margin: 36px auto 70px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:26px;">
        <div>
            <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:var(--primary);">
                <i class="fas fa-gauge-high"></i> Dashboard Admin KopiKirLah
            </h1>
            <p style="color:var(--slate); font-size:0.92rem;">Ringkasan operasional agroindustri, stok FIFO, pesanan, dan statistik basis data kopi Indonesia.</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('admin.batches.index') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Input Batch</a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-box-open"></i> Kelola Produk</a>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-chart-line"></i> Laporan Laba</a>
        </div>
    </div>

    <!-- KPI AGROINDUSTRI -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Batch Panen</div>
            <div class="stat-val">{{ $totalBatches }}</div>
            <div style="font-size:0.78rem; color:var(--slate);">Sisa stok: <strong>{{ number_format($totalStockKg, 1) }} kg</strong></div>
        </div>
        <div class="stat-card" style="border-left-color:#2E6B9E;">
            <div class="stat-label">Produk Katalog</div>
            <div class="stat-val" style="color:#2E6B9E;">{{ $totalProducts }}</div>
            <div style="font-size:0.78rem; color:var(--slate);">{{ $productsWithRegion }} terhubung daerah &bull; {{ $productsWithGI }} bertaut IG</div>
        </div>
        <div class="stat-card" style="border-left-color:#27AE60;">
            <div class="stat-label">Total Penjualan Aktif</div>
            <div class="stat-val" style="color:#27AE60; font-size:1.5rem;">{{ \App\Services\CoffeeAgroService::formatRupiah($totalRevenue) }}</div>
            <div style="font-size:0.78rem; color:var(--slate);">Dari {{ $totalOrders }} pesanan valid</div>
        </div>
        <div class="stat-card" style="border-left-color:#B8860B;">
            <div class="stat-label">Dataset Kopi Indonesia</div>
            <div class="stat-val" style="color:#B8860B;">{{ $totalRegions }} / {{ $totalGIs }}</div>
            <div style="font-size:0.78rem; color:var(--slate);">25 Daerah Kopi &bull; 44 Indikasi Geografis</div>
        </div>
    </div>

    <!-- PESANAN TERBARU & STOK MENIPIS -->
    <div class="admin-split-grid" style="margin-bottom:30px;">
        <div class="table-card" style="margin:0;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                <h3 style="color:var(--primary); font-size:1.15rem;"><i class="fas fa-clipboard-list"></i> Pesanan Terbaru</h3>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Semua Pesanan</a>
            </div>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $ord)
                        <tr>
                            <td><strong>{{ $ord->order_code }}</strong></td>
                            <td>{{ $ord->customer_name }}</td>
                            <td>{{ \App\Services\CoffeeAgroService::formatRupiah($ord->total) }}</td>
                            <td><span class="badge-status status-{{ $ord->status }}">{{ $ord->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center;">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="summary-card">
            <h3 style="color:var(--primary); font-size:1.15rem; margin-bottom:14px;"><i class="fas fa-exclamation-triangle"></i> Produk Stok Menipis (&le; 15 pcs)</h3>
            @if ($lowStockProducts->isEmpty())
                <p style="color:#27AE60; font-size:0.9rem;"><i class="fas fa-check-circle"></i> Semua stok kemasan produk dalam kondisi aman.</p>
            @else
                <ul style="list-style:none; font-size:0.88rem;">
                    @foreach ($lowStockProducts as $lp)
                        <li style="padding:8px 0; border-bottom:1px solid var(--cream-light); display:flex; justify-content:space-between;">
                            <span><strong>{{ $lp->name }}</strong> ({{ $lp->origin }})</span>
                            <span style="color:#C0392B; font-weight:700;">Sisa {{ $lp->stock }} pcs</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <!-- VISUALISASI RINGKAS STATISTIK KOPI INDONESIA DI DASHBOARD ADMIN -->
    <div class="summary-card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:18px;">
            <div>
                <h3 style="color:var(--primary); font-size:1.2rem;"><i class="fas fa-chart-bar"></i> Statistik Dataset Kopi Indonesia</h3>
                <p style="font-size:0.84rem; color:var(--slate);">Diambil langsung dari tabel <code>coffee_regions</code> &amp; <code>coffee_geographical_indications</code>.</p>
            </div>
            <a href="{{ route('nusantara.statistics') }}" class="btn btn-outline btn-sm">Buka Statistik &amp; Peta Lengkap &rarr;</a>
        </div>

        <div class="two-col-grid">
            <div style="height:260px;"><canvas id="adminProvinceChart"></canvas></div>
            <div style="height:260px;"><canvas id="adminSpeciesYearChart"></canvas></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    new Chart(document.getElementById('adminProvinceChart'), {
        type: 'bar',
        data: {
            labels: @json($regionsByProvince->pluck('province')),
            datasets: [{
                label: 'Daerah Kopi per Provinsi',
                data: @json($regionsByProvince->pluck('total')),
                backgroundColor: '#5A493B',
                borderRadius: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    new Chart(document.getElementById('adminSpeciesYearChart'), {
        type: 'line',
        data: {
            labels: @json($giByYear->pluck('registration_year')),
            datasets: [{
                label: 'Pendaftaran IG per Tahun',
                data: @json($giByYear->pluck('total')),
                borderColor: '#27AE60',
                backgroundColor: 'rgba(39, 174, 96, 0.15)',
                fill: true,
                tension: 0.3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
});
</script>
@endpush
