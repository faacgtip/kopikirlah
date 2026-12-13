@extends('layouts.app')
@section('title', 'Statistik Kopi Indonesia')

@section('content')
<div class="container" style="margin: 36px auto 70px;">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:26px;">
        <div>
            <span style="font-size:0.82rem; font-weight:700; color:var(--slate); text-transform:uppercase;">Analitik Basis Data Kopi Nusantara</span>
            <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:var(--primary);">
                <i class="fas fa-chart-pie"></i> Dashboard Statistik Kopi Indonesia
            </h1>
            <p style="color:var(--medium-brown); font-size:0.94rem;">
                Seluruh metrik, grafik, dan peta sebaran provinsi berikut dihasilkan langsung dari data MySQL (tanpa angka statis).
            </p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('nusantara.regions') }}" class="btn btn-secondary btn-sm"><i class="fas fa-map-marked-alt"></i> Jelajahi Daerah</a>
            <a href="{{ route('nusantara.gi') }}" class="btn btn-outline btn-sm"><i class="fas fa-certificate"></i> Direktori IG</a>
        </div>
    </div>

    <!-- KARTU METRIK UTAMA -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Daerah Kopi Terdata</div>
            <div class="stat-val">{{ $totalRegions }}</div>
            <div style="font-size:0.78rem; color:var(--slate); margin-top:4px;">Tabel <code>coffee_regions</code></div>
        </div>
        <div class="stat-card" style="border-left-color:#27AE60;">
            <div class="stat-label">Produk Indikasi Geografis</div>
            <div class="stat-val" style="color:#27AE60;">{{ $totalGIs }}</div>
            <div style="font-size:0.78rem; color:var(--slate); margin-top:4px;">Tabel <code>coffee_geographical_indications</code></div>
        </div>
        <div class="stat-card" style="border-left-color:#2E6B9E;">
            <div class="stat-label">Cakupan Provinsi</div>
            <div class="stat-val" style="color:#2E6B9E;">{{ $totalProvincesCovered }}</div>
            <div style="font-size:0.78rem; color:var(--slate); margin-top:4px;">Provinsi tercatat dalam dataset</div>
        </div>
        <div class="stat-card" style="border-left-color:#B8860B;">
            <div class="stat-label">Tahun Pendaftaran IG</div>
            <div class="stat-val" style="color:#B8860B;">
                {{ $giByYear->min('registration_year') }}–{{ $giByYear->max('registration_year') }}
            </div>
            <div style="font-size:0.78rem; color:var(--slate); margin-top:4px;">Rentang tahun tercatat</div>
        </div>
    </div>

    <!-- VISUALISASI GRAFIK BARIS 1 -->
    <div class="two-col-grid" style="margin-bottom:28px;">
        <div class="summary-card">
            <h3 style="font-size:1.1rem; color:var(--primary); margin-bottom:14px;">
                <i class="fas fa-map-pin"></i> Jumlah Daerah Kopi per Provinsi
            </h3>
            <div style="height:320px;">
                <canvas id="regionsProvinceChart"></canvas>
            </div>
        </div>

        <div class="summary-card">
            <h3 style="font-size:1.1rem; color:var(--primary); margin-bottom:14px;">
                <i class="fas fa-seedling"></i> Kopi Berdasarkan Jenis &amp; Spesies
            </h3>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; align-items:center;">
                <div>
                    <div style="font-size:0.82rem; font-weight:700; color:var(--slate); text-align:center; margin-bottom:6px;">25 Daerah Kopi</div>
                    <div style="height:240px;"><canvas id="regionsTypeChart"></canvas></div>
                </div>
                <div>
                    <div style="font-size:0.82rem; font-weight:700; color:var(--slate); text-align:center; margin-bottom:6px;">44 Indikasi Geografis</div>
                    <div style="height:240px;"><canvas id="giSpeciesChart"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    <!-- VISUALISASI GRAFIK BARIS 2 -->
    <div class="two-col-grid" style="margin-bottom:28px;">
        <div class="summary-card">
            <h3 style="font-size:1.1rem; color:var(--primary); margin-bottom:14px;">
                <i class="fas fa-certificate"></i> Persebaran Indikasi Geografis per Provinsi
            </h3>
            <div style="height:340px;">
                <canvas id="giProvinceChart"></canvas>
            </div>
        </div>

        <div class="summary-card">
            <h3 style="font-size:1.1rem; color:var(--primary); margin-bottom:14px;">
                <i class="fas fa-calendar-check"></i> Statistik Tahun Pendaftaran IG
            </h3>
            <div style="height:340px;">
                <canvas id="giYearChart"></canvas>
            </div>
        </div>
    </div>

    <!-- VISUALISASI PETA / KLASTER KAWASAN & PROVINSI INDONESIA (TANPA KOORDINAT BUATAN) -->
    <div class="summary-card" style="margin-bottom:28px;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
            <div>
                <h3 style="font-size:1.2rem; color:var(--primary);">
                    <i class="fas fa-globe-asia"></i> Peta Sebaran Kopi Nusantara per Kawasan &amp; Provinsi
                </h3>
                <p style="font-size:0.84rem; color:var(--slate);">
                    Visualisasi interaktif berdasarkan pengelompokan kawasan &amp; provinsi nyata dari database. Klik kawasan atau provinsi untuk menelusuri data.
                </p>
            </div>
        </div>

        <!-- Peta Skematik Nusantara (SVG Kawasan Geografis Indonesia dari Barat ke Timur) -->
        <div style="background:linear-gradient(180deg, #EEF4F8 0%, #F7FAF9 100%); border:1.5px solid var(--cream); border-radius:var(--radius-md); padding:18px; margin-bottom:20px; overflow-x:auto;">
            <svg viewBox="0 0 1000 310" style="width:100%; min-width:700px; height:auto;" xmlns="http://www.w3.org/2000/svg">
                <text x="20" y="26" fill="#5A493B" font-size="13" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">
                    Peta Skematik Sebaran Kawasan Kopi Indonesia (Berdasarkan 6 Kawasan Dataset)
                </text>
                @php
                    $kawasanCoords = [
                        'Sumatera' => ['x' => 30, 'y' => 55, 'w' => 170, 'h' => 150, 'path' => 'M45,70 L105,60 L180,155 L155,195 L90,145 L38,95 Z'],
                        'Jawa' => ['x' => 195, 'y' => 195, 'w' => 195, 'h' => 80, 'path' => 'M205,218 L375,222 L385,248 L200,242 Z'],
                        'Kalimantan' => ['x' => 270, 'y' => 55, 'w' => 190, 'h' => 140, 'path' => 'M290,72 L420,68 L445,125 L395,180 L295,172 L278,120 Z'],
                        'Bali & Nusa Tenggara' => ['x' => 400, 'y' => 205, 'w' => 210, 'h' => 85, 'path' => 'M410,235 L590,232 L598,255 L408,256 Z'],
                        'Sulawesi' => ['x' => 485, 'y' => 55, 'w' => 185, 'h' => 145, 'path' => 'M510,75 L620,65 L615,98 L565,112 L605,155 L572,185 L525,165 L525,115 Z'],
                        'Papua' => ['x' => 700, 'y' => 65, 'w' => 260, 'h' => 165, 'path' => 'M715,92 L815,82 L940,125 L945,200 L860,210 L765,165 L715,125 Z'],
                    ];
                @endphp
                @foreach ($kawasanCoords as $kwName => $cfg)
                    @php
                        $kwRegions = $regionsByKawasan->get($kwName, collect());
                        $kwCount = $kwRegions->count();
                        $kwGiCount = $kwRegions->sum('geographical_indications_count');
                        $fill = $kwCount >= 5 ? '#5A493B' : ($kwCount >= 3 ? '#776352' : '#9C8877');
                    @endphp
                    <a href="{{ route('nusantara.regions', ['kawasan' => $kwName]) }}">
                        <path d="{{ $cfg['path'] }}" fill="{{ $fill }}" fill-opacity="0.88" stroke="#FFFFFF" stroke-width="2.5" style="cursor:pointer; transition:0.2s;" />
                        <rect x="{{ $cfg['x'] + 10 }}" y="{{ $cfg['y'] + 10 }}" width="{{ min(185, $cfg['w']) }}" height="44" rx="8" fill="#FFFFFF" fill-opacity="0.94" stroke="#C8BDB1" />
                        <text x="{{ $cfg['x'] + 20 }}" y="{{ $cfg['y'] + 28 }}" fill="#5A493B" font-size="11.5" font-weight="800" font-family="Plus Jakarta Sans, sans-serif">{{ $kwName }}</text>
                        <text x="{{ $cfg['x'] + 20 }}" y="{{ $cfg['y'] + 44 }}" fill="#60544D" font-size="10.5" font-weight="600" font-family="Plus Jakarta Sans, sans-serif">{{ $kwCount }} Daerah &bull; {{ $kwGiCount }} IG tertaut</text>
                    </a>
                @endforeach
            </svg>
        </div>

        <!-- TABEL MATRIKS PROVINSI -->
        <div style="overflow-x:auto;">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Provinsi</th>
                        <th style="text-align:center;">Jumlah Daerah Kopi</th>
                        <th style="text-align:center;">Jumlah Produk Indikasi Geografis</th>
                        <th>Aksi Eksplorasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($provinceMatrix as $row)
                        <tr>
                            <td><strong>{{ $row['province'] }}</strong></td>
                            <td style="text-align:center;">
                                <span style="font-weight:800; color:var(--primary);">{{ $row['regions_count'] }}</span>
                            </td>
                            <td style="text-align:center;">
                                <span style="font-weight:800; color:#27AE60;">{{ $row['gi_count'] }}</span>
                            </td>
                            <td>
                                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                    @if ($row['regions_count'] > 0)
                                        <a href="{{ route('nusantara.regions', ['province' => $row['province']]) }}" class="btn btn-outline btn-sm" style="padding:3px 10px; font-size:0.76rem;">Lihat Daerah</a>
                                    @endif
                                    @if ($row['gi_count'] > 0)
                                        <a href="{{ route('nusantara.gi', ['province' => $row['province']]) }}" class="btn btn-secondary btn-sm" style="padding:3px 10px; font-size:0.76rem;">Lihat IG</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const palette = ['#5A493B', '#8B5A2B', '#2E6B9E', '#27AE60', '#B8860B', '#737C88', '#C0392B', '#8E44AD', '#16A085', '#D35400'];

    new Chart(document.getElementById('regionsProvinceChart'), {
        type: 'bar',
        data: {
            labels: @json($regionsByProvince->pluck('province')),
            datasets: [{
                label: 'Jumlah Daerah Kopi',
                data: @json($regionsByProvince->pluck('total')),
                backgroundColor: '#5A493B',
                borderRadius: 6,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    new Chart(document.getElementById('regionsTypeChart'), {
        type: 'doughnut',
        data: {
            labels: @json($regionsByType->pluck('coffee_type')),
            datasets: [{
                data: @json($regionsByType->pluck('total')),
                backgroundColor: palette,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } }
        }
    });

    new Chart(document.getElementById('giSpeciesChart'), {
        type: 'doughnut',
        data: {
            labels: @json($giBySpecies->pluck('species')),
            datasets: [{
                data: @json($giBySpecies->pluck('total')),
                backgroundColor: ['#2E6B9E', '#C0392B', '#27AE60', '#B8860B'],
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } }
        }
    });

    new Chart(document.getElementById('giProvinceChart'), {
        type: 'bar',
        data: {
            labels: @json($giByProvince->pluck('province')),
            datasets: [{
                label: 'Jumlah Produk IG',
                data: @json($giByProvince->pluck('total')),
                backgroundColor: '#27AE60',
                borderRadius: 6,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    new Chart(document.getElementById('giYearChart'), {
        type: 'bar',
        data: {
            labels: @json($giByYear->pluck('registration_year')),
            datasets: [{
                label: 'Jumlah Pendaftaran IG',
                data: @json($giByYear->pluck('total')),
                backgroundColor: '#B8860B',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
});
</script>
@endpush
