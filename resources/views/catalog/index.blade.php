@extends('layouts.app')
@section('title', 'Katalog Produk')

@section('content')
@php
    $allCatalogPayload = \App\Models\Product::with(['batch', 'coffeeRegion', 'geographicalIndication'])
        ->get()
        ->map(function ($p) {
            return [
                'id' => $p->id,
                'code' => $p->code,
                'name' => $p->name,
                'origin' => $p->origin,
                'region_id' => $p->coffee_region_id,
                'region_name' => $p->coffeeRegion?->name ?? '',
                'province' => $p->coffeeRegion?->province ?? '',
                'coffee_type' => $p->coffeeRegion?->coffee_type ?? '',
                'grade' => $p->grade,
                'roast_level' => $p->roast_level,
                'size_gram' => $p->size_gram,
                'price' => (int) $p->price,
                'stock' => (int) $p->stock,
                'cupping_score' => (float) ($p->batch?->cupping_score ?? 80.0),
                'description' => $p->description ?? '',
                'image_url' => asset($p->image),
                'detail_url' => route('catalog.show', $p),
                'has_ig' => (bool) $p->geographicalIndication,
                'idg_number' => $p->geographicalIndication?->idg_number ?? '',
            ];
        })
        ->values();
@endphp
<div class="container" id="catalog-scala-root" data-cart-add-url="{{ route('cart.add') }}" data-fallback-img="{{ asset('assets/images/products/kopikirlah-product-mockup.jpg') }}">
    <script id="catalog-scala-data" type="application/json">@json($allCatalogPayload)</script>
    <div style="margin: 30px 0 10px;">
        <h1 style="font-family:var(--font-serif); color:var(--primary); font-size:2.2rem;">Katalog Kopi Agroindustri</h1>
        <p style="color:var(--slate); font-size:0.95rem;">Telusuri biji kopi tergrading dengan sertifikasi skor cupping, informasi daerah kopi Indonesia, dan alur batch yang jelas.</p>
    </div>

    <div class="catalog-layout">
        <aside class="filter-sidebar">
            <h3 class="filter-title"><i class="fas fa-filter"></i> Filter Produk</h3>
            <form action="{{ route('catalog.index') }}" method="GET" id="catalog-filter-form">
                <div class="filter-group">
                    <label><i class="fas fa-search"></i> Cari Kopi</label>
                    <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Nama / aroma...">
                </div>

                <div class="filter-group">
                    <label>Asal Daerah (Produk)</label>
                    <select name="origin" class="form-control">
                        <option value="">Semua Daerah</option>
                        @foreach ($origins as $org)
                            <option value="{{ $org }}" {{ $originFilter === $org ? 'selected' : '' }}>{{ $org }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Daerah Kopi Nusantara (Dataset)</label>
                    <select name="region_id" class="form-control">
                        <option value="">Semua Daerah Nusantara</option>
                        @foreach ($regions as $reg)
                            <option value="{{ $reg->id }}" {{ (string) $regionFilter === (string) $reg->id ? 'selected' : '' }}>
                                {{ $reg->name }} — {{ $reg->province }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Grade Mutu</label>
                    <select name="grade" class="form-control">
                        <option value="">Semua Grade</option>
                        <option value="Specialty" {{ $gradeFilter === 'Specialty' ? 'selected' : '' }}>Specialty (&ge;85)</option>
                        <option value="Premium" {{ $gradeFilter === 'Premium' ? 'selected' : '' }}>Premium (80-84)</option>
                        <option value="Komersial" {{ $gradeFilter === 'Komersial' ? 'selected' : '' }}>Komersial (&lt;80)</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Tingkat Sangrai (Roast)</label>
                    <select name="roast" class="form-control">
                        <option value="">Semua Roast</option>
                        <option value="Light" {{ $roastFilter === 'Light' ? 'selected' : '' }}>Light Roast</option>
                        <option value="Medium" {{ $roastFilter === 'Medium' ? 'selected' : '' }}>Medium Roast</option>
                        <option value="Dark" {{ $roastFilter === 'Dark' ? 'selected' : '' }}>Dark Roast</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Urutkan Berdasarkan</label>
                    <select name="sort" class="form-control">
                        <option value="cupping_desc" {{ $sort === 'cupping_desc' ? 'selected' : '' }}>Skor Cupping Tertinggi</option>
                        <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                        <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Nama Produk (A - Z)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-check"></i> Terapkan Filter</button>
                <a href="{{ route('catalog.index') }}" id="catalog-reset-btn" class="btn btn-outline btn-block btn-sm" style="margin-top:10px;">Reset Filter</a>
            </form>
        </aside>

        <main>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px; flex-wrap:wrap; gap:10px;">
                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                    <h3 id="catalog-count-label" style="font-size:1.15rem; color:var(--primary); font-weight:700;">
                        Ditemukan {{ $products->count() }} Produk
                    </h3>
                    <span style="font-size:0.75rem; font-weight:700; padding:3px 10px; border-radius:9999px; background:var(--cream-light); color:var(--primary); border:1px solid var(--cream);">
                        Scala.js FP Filter
                    </span>
                </div>
                <a href="{{ route('nusantara.regions') }}" class="btn btn-outline btn-sm">
                    <i class="fas fa-map-marked-alt"></i> Jelajahi 25 Daerah Kopi Nusantara
                </a>
            </div>

            <div id="catalog-product-grid" class="{{ $products->isEmpty() ? '' : 'product-grid' }}">
                @if ($products->isEmpty())
                    <div style="background:var(--white); padding:50px; text-align:center; border-radius:var(--radius-md); border:1.5px solid var(--cream);">
                        <i class="fas fa-coffee" style="font-size:3rem; color:var(--cream); margin-bottom:14px;"></i>
                        <h3 style="color:var(--primary); margin-bottom:8px;">Kopi Tidak Ditemukan</h3>
                        <p style="color:var(--slate); font-size:0.9rem;">Coba ubah kata kunci pencarian atau reset filter yang dipilih.</p>
                    </div>
                @else
                    @foreach ($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                @endif
            </div>
        </main>
    </div>
</div>
@endsection
