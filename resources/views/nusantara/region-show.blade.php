@extends('layouts.app')
@section('title', 'Kopi ' . $region->name)

@section('content')
<div class="container" style="max-width: 1050px; margin: 36px auto 70px;">
    <div style="margin-bottom:20px;">
        <a href="{{ route('nusantara.regions') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali ke Eksplorasi Kopi</a>
    </div>

    <div class="summary-card" style="margin-bottom:28px; border-left:6px solid var(--primary);">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:14px; margin-bottom:16px;">
            <div>
                <span style="font-size:0.82rem; font-weight:700; color:var(--slate); text-transform:uppercase;">
                    Daerah Kopi #{{ $region->region_number }} &bull; Kawasan {{ $region->kawasan }}
                </span>
                <h1 style="font-family:var(--font-serif); font-size:2.3rem; color:var(--primary); margin-top:4px;">{{ $region->name }}</h1>
                <p style="font-size:0.98rem; color:var(--medium-brown); font-weight:600;">
                    <i class="fas fa-map-marker-alt"></i> Provinsi {{ $region->province }}
                </p>
            </div>
            <span class="badge-species species-arabika" style="font-size:0.88rem; padding:6px 14px;">{{ $region->coffee_type }}</span>
        </div>

        <div class="two-col-grid" style="gap:18px;">
            <div style="background:var(--cream-lighter); padding:14px; border-radius:var(--radius-sm);">
                <small style="color:var(--slate); font-weight:700; text-transform:uppercase;">Daerah Panen / Wilayah</small>
                <p style="color:var(--primary-dark); font-weight:600; margin-top:4px;">{{ $region->harvest_area }}</p>
            </div>
            <div style="background:var(--cream-lighter); padding:14px; border-radius:var(--radius-sm);">
                <small style="color:var(--slate); font-weight:700; text-transform:uppercase;">Catatan Karakter / Informasi Atlas</small>
                <p style="color:var(--medium-brown); margin-top:4px;">{{ $region->notes ?: 'Belum ada catatan tambahan pada atlas.' }}</p>
            </div>
        </div>
    </div>

    <!-- INDIKASI GEOGRAFIS TERKAIT -->
    <div class="table-card" style="margin-bottom:28px;">
        <h3 style="font-size:1.2rem; color:var(--primary); margin-bottom:14px;">
            <i class="fas fa-certificate"></i> Produk Indikasi Geografis Terkait ({{ $region->geographicalIndications->count() }})
        </h3>
        @if ($region->geographicalIndications->isEmpty())
            <p style="color:var(--slate); font-size:0.9rem;">Belum ada entri Indikasi Geografis yang tertaut langsung ke kawasan {{ $region->name }} pada tabel direktori IG.</p>
        @else
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>No. IDG</th>
                        <th>Nama Produk IG</th>
                        <th>Spesies</th>
                        <th>Kabupaten / Wilayah</th>
                        <th>Tahun</th>
                        <th>Status Atlas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($region->geographicalIndications as $gi)
                        <tr>
                            <td><strong>{{ $gi->idg_number }}</strong></td>
                            <td>{{ $gi->product_name }}</td>
                            <td>{{ $gi->species }}</td>
                            <td>{{ $gi->district }}</td>
                            <td><strong>{{ $gi->registration_year }}</strong></td>
                            <td>{{ $gi->atlas_status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <!-- PRODUK KOPIKIRLAH DARI DAERAH INI -->
    <div>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
            <h3 style="font-family:var(--font-serif); font-size:1.6rem; color:var(--primary);">
                Produk KopiKirLah dari {{ $region->name }} ({{ $region->products->count() }})
            </h3>
            <a href="{{ route('catalog.index', ['region_id' => $region->id]) }}" class="btn btn-outline btn-sm">Lihat di Katalog</a>
        </div>
        @if ($region->products->isEmpty())
            <div class="summary-card" style="text-align:center;">
                <p style="color:var(--slate);">Saat ini belum ada produk kemasan KopiKirLah dari {{ $region->name }} di katalog.</p>
            </div>
        @else
            <div class="product-grid">
                @foreach ($region->products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
