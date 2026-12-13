@extends('layouts.app')
@section('title', 'Eksplorasi Kopi Nusantara')

@section('content')
<div class="container" style="margin: 36px auto 70px;">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:14px; margin-bottom:24px;">
        <div>
            <span style="font-size:0.82rem; font-weight:700; color:var(--slate); text-transform:uppercase;">Atlas Daerah Kopi Indonesia</span>
            <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:var(--primary);">
                <i class="fas fa-map-marked-alt"></i> Eksplorasi Kopi Nusantara
            </h1>
            <p style="color:var(--medium-brown); font-size:0.94rem; max-width:700px;">
                Kenali 25 daerah penghasil kopi Arabika, Robusta, dan Liberika di Indonesia beserta wilayah panen, provinsi, dan karakteristik rasanya.
            </p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('nusantara.gi') }}" class="btn btn-secondary btn-sm"><i class="fas fa-certificate"></i> Direktori 44 IG</a>
            <a href="{{ route('nusantara.statistics') }}" class="btn btn-outline btn-sm"><i class="fas fa-chart-pie"></i> Statistik &amp; Peta</a>
        </div>
    </div>

    <!-- FILTER & PENCARIAN -->
    <div class="summary-card" style="margin-bottom:26px;">
        <form action="{{ route('nusantara.regions') }}" method="GET" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:14px; align-items:end;">
            <div>
                <label style="display:block; font-size:0.82rem; font-weight:700; color:var(--medium-brown); margin-bottom:6px;">Cari Nama Kopi / Wilayah</label>
                <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Contoh: Gayo, Kintamani, Toraja...">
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
                <label style="display:block; font-size:0.82rem; font-weight:700; color:var(--medium-brown); margin-bottom:6px;">Jenis Kopi</label>
                <select name="coffee_type" class="form-control">
                    <option value="">Semua Jenis</option>
                    @foreach ($coffeeTypes as $type)
                        <option value="{{ $type }}" {{ $coffeeType === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display:block; font-size:0.82rem; font-weight:700; color:var(--medium-brown); margin-bottom:6px;">Kawasan</label>
                <select name="kawasan" class="form-control">
                    <option value="">Semua Kawasan</option>
                    @foreach ($kawasans as $kw)
                        <option value="{{ $kw }}" {{ $kawasan === $kw ? 'selected' : '' }}>{{ $kw }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:8px;">
                <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fas fa-search"></i> Filter</button>
                @if ($search !== '' || $province !== '' || $coffeeType !== '' || $kawasan !== '')
                    <a href="{{ route('nusantara.regions') }}" class="btn btn-outline">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div style="margin-bottom:16px; font-weight:700; color:var(--primary);">
        Menampilkan {{ $regions->count() }} Daerah Kopi Indonesia
    </div>

    @if ($regions->isEmpty())
        <div class="summary-card" style="text-align:center; padding:50px;">
            <p style="color:var(--slate);">Tidak ada daerah kopi yang cocok dengan kriteria pencarian.</p>
        </div>
    @else
        <div class="region-grid">
            @foreach ($regions as $reg)
                @php
                    $speciesClass = match (true) {
                        str_contains($reg->coffee_type, '&') => 'species-mixed',
                        str_contains($reg->coffee_type, 'Arabika') => 'species-arabika',
                        str_contains($reg->coffee_type, 'Robusta') => 'species-robusta',
                        str_contains($reg->coffee_type, 'Liberika') => 'species-liberika',
                        default => 'species-other',
                    };
                @endphp
                <div class="region-card">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:10px;">
                        <span style="font-size:0.78rem; font-weight:700; color:var(--slate); text-transform:uppercase;">
                            #{{ $reg->region_number }} &bull; {{ $reg->kawasan }}
                        </span>
                        <span class="badge-species {{ $speciesClass }}">{{ $reg->coffee_type }}</span>
                    </div>

                    <h3 style="font-family:var(--font-serif); font-size:1.35rem; color:var(--primary); margin-bottom:4px;">
                        <a href="{{ route('nusantara.regions.show', $reg) }}">{{ $reg->name }}</a>
                    </h3>
                    <div style="font-size:0.86rem; font-weight:700; color:var(--medium-brown); margin-bottom:10px;">
                        <i class="fas fa-map-pin"></i> {{ $reg->province }}
                    </div>

                    <div style="font-size:0.84rem; color:var(--medium-brown); margin-bottom:10px;">
                        <strong>Daerah Panen / Wilayah:</strong><br>
                        {{ $reg->harvest_area }}
                    </div>

                    @if ($reg->notes)
                        <p style="font-size:0.82rem; color:var(--slate); background:var(--cream-lighter); padding:10px; border-radius:var(--radius-sm); margin-bottom:14px; line-height:1.5;">
                            {{ $reg->notes }}
                        </p>
                    @endif

                    <div style="margin-top:auto; padding-top:12px; border-top:1px solid var(--cream-light); display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap;">
                        <div style="display:flex; gap:6px; flex-wrap:wrap;">
                            @if ($reg->geographical_indications_count > 0)
                                <span class="badge-ig"><i class="fas fa-certificate"></i> {{ $reg->geographical_indications_count }} IG</span>
                            @endif
                            @if ($reg->products_count > 0)
                                <span style="font-size:0.74rem; font-weight:700; background:var(--cream-light); color:var(--primary); padding:3px 9px; border-radius:var(--radius-full);">
                                    {{ $reg->products_count }} Produk Toko
                                </span>
                            @endif
                        </div>
                        <a href="{{ route('nusantara.regions.show', $reg) }}" class="btn btn-outline btn-sm">
                            Detail <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
