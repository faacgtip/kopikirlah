@extends('layouts.app')
@section('title', 'Direktori Indikasi Geografis')

@section('content')
<div class="container" style="margin: 36px auto 70px;">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:24px;">
        <div>
            <span style="font-size:0.82rem; font-weight:700; color:var(--slate); text-transform:uppercase;">Pangkalan Data Kekayaan Intelektual &amp; Atlas</span>
            <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:var(--primary);">
                <i class="fas fa-certificate"></i> Direktori Indikasi Geografis Kopi Indonesia
            </h1>
            <p style="color:var(--medium-brown); font-size:0.94rem; max-width:740px;">
                Daftar 44 produk Indikasi Geografis (IG) kopi Indonesia lengkap dengan nomor IDG, spesies, wilayah asal, provinsi, dan tahun pendaftaran.
            </p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('nusantara.regions') }}" class="btn btn-secondary btn-sm"><i class="fas fa-map-marked-alt"></i> 25 Daerah Kopi</a>
            <a href="{{ route('nusantara.statistics') }}" class="btn btn-outline btn-sm"><i class="fas fa-chart-pie"></i> Statistik IG</a>
        </div>
    </div>

    <!-- FILTER & PENCARIAN -->
    <div class="summary-card" style="margin-bottom:24px;">
        <form action="{{ route('nusantara.gi') }}" method="GET" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap:12px; align-items:end;">
            <div>
                <label style="display:block; font-size:0.82rem; font-weight:700; color:var(--medium-brown); margin-bottom:6px;">Cari Produk / No. IDG / Wilayah</label>
                <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="IDG000000005 atau Gayo...">
            </div>

            <div>
                <label style="display:block; font-size:0.82rem; font-weight:700; color:var(--medium-brown); margin-bottom:6px;">Provinsi</label>
                <select name="province" class="form-control">
                    <option value="">Semua Provinsi</option>
                    @foreach ($provinces as $prov)
                        <option value="{{ $prov }}" {{ $province === $prov ? 'selected' : '' }}>{{ $prov }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display:block; font-size:0.82rem; font-weight:700; color:var(--medium-brown); margin-bottom:6px;">Spesies</label>
                <select name="species" class="form-control">
                    <option value="">Semua Spesies</option>
                    @foreach ($speciesList as $sp)
                        <option value="{{ $sp }}" {{ $species === $sp ? 'selected' : '' }}>{{ $sp }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display:block; font-size:0.82rem; font-weight:700; color:var(--medium-brown); margin-bottom:6px;">Tahun Daftar</label>
                <select name="year" class="form-control">
                    <option value="">Semua Tahun</option>
                    @foreach ($years as $yr)
                        <option value="{{ $yr }}" {{ (string) $year === (string) $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display:block; font-size:0.82rem; font-weight:700; color:var(--medium-brown); margin-bottom:6px;">Status Atlas</label>
                <select name="atlas_status" class="form-control">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:8px;">
                <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fas fa-filter"></i> Filter</button>
                @if ($search !== '' || $province !== '' || $species !== '' || $year !== '' || $status !== '')
                    <a href="{{ route('nusantara.gi') }}" class="btn btn-outline">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; flex-wrap:wrap; gap:10px;">
            <h3 style="color:var(--primary); font-size:1.15rem;">Ditemukan {{ $indications->count() }} Produk Indikasi Geografis</h3>
            <span style="font-size:0.8rem; color:var(--slate);">Sumber: Barisan Kopi Indonesia (diakses 8 Desember 2026)</span>
        </div>

        <table class="custom-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. IDG</th>
                    <th>Nama Produk Indikasi Geografis</th>
                    <th>Spesies</th>
                    <th>Kabupaten / Wilayah</th>
                    <th>Provinsi</th>
                    <th>Tahun</th>
                    <th>Status Atlas</th>
                    <th>Tautan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($indications as $idx => $gi)
                    @php
                        $spClass = match ($gi->species) {
                            'Arabika' => 'species-arabika',
                            'Robusta' => 'species-robusta',
                            'Liberika' => 'species-liberika',
                            default => 'species-other',
                        };
                    @endphp
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><strong>{{ $gi->idg_number }}</strong></td>
                        <td>
                            <strong>{{ $gi->product_name }}</strong>
                            @if ($gi->products->isNotEmpty())
                                <div style="margin-top:3px;">
                                    @foreach ($gi->products as $prod)
                                        <a href="{{ route('catalog.show', $prod) }}" class="badge-ig" style="text-decoration:none;">
                                            <i class="fas fa-shopping-bag"></i> {{ $prod->name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td><span class="badge-species {{ $spClass }}">{{ $gi->species }}</span></td>
                        <td>{{ $gi->district }}</td>
                        <td>{{ $gi->province }}</td>
                        <td><strong>{{ $gi->registration_year }}</strong></td>
                        <td><span style="font-size:0.8rem; color:var(--medium-brown);">{{ $gi->atlas_status }}</span></td>
                        <td>
                            @if ($gi->coffeeRegion)
                                <a href="{{ route('nusantara.regions.show', $gi->coffeeRegion) }}" class="btn btn-outline btn-sm" style="padding:3px 10px; font-size:0.76rem;">
                                    {{ $gi->coffeeRegion->name }}
                                </a>
                            @else
                                <span style="font-size:0.78rem; color:var(--slate);">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center; padding:30px; color:var(--slate);">Data tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="summary-card" style="background:var(--cream-lighter); font-size:0.84rem; color:var(--medium-brown);">
        <strong>Catatan Dataset (Panduan &amp; Sumber):</strong>
        Data merupakan kompilasi/transkripsi dari <a href="https://www.barisankopiindonesia.com/single-origin.html" target="_blank" rel="noopener noreferrer" style="text-decoration:underline;">Barisan Kopi Indonesia</a> (diakses 8 Desember 2026). Untuk keperluan penelitian, verifikasi kembali nomor IDG, spesies, dan tahun pada PDKI/DJKI Kemenkumham RI.
    </div>
</div>
@endsection
