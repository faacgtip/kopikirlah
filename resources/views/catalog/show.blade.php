@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container" style="max-width: 1050px; margin: 36px auto 70px;">
    <div style="margin-bottom:20px;">
        <a href="{{ route('catalog.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali ke Katalog</a>
    </div>

    <!-- DETAIL UTAMA PRODUK -->
    <div class="summary-card" style="margin-bottom: 28px;">
        <div class="two-col-grid" style="align-items:center; gap:32px;">
            <div style="background:var(--cream-light); border-radius:var(--radius-md); overflow:hidden; position:relative; min-height:320px; display:flex; align-items:center; justify-content:center;">
                <span class="badge-grade grade-{{ $product->grade }}" style="font-size:0.85rem; padding:6px 14px;">{{ $product->grade }}</span>
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width:100%; max-height:380px; object-fit:cover;" onerror="this.src='{{ asset('assets/images/products/kopikirlah-product-mockup.jpg') }}'">
            </div>

            <div>
                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-bottom:8px;">
                    <span class="card-origin" style="margin:0;"><i class="fas fa-tag"></i> {{ $product->category }}</span>
                    <span style="font-size:0.78rem; color:var(--slate);">&bull; Kode: <strong>{{ $product->code }}</strong></span>
                    @if ($product->geographicalIndication)
                        <span class="badge-ig"><i class="fas fa-certificate"></i> Terdaftar Indikasi Geografis</span>
                    @endif
                </div>

                <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:var(--primary); margin-bottom:10px;">{{ $product->name }}</h1>

                <div style="font-size:1.75rem; font-weight:800; color:var(--primary); margin-bottom:14px;">
                    {{ \App\Services\CoffeeAgroService::formatRupiah($product->price) }}
                    <span style="font-size:0.9rem; font-weight:600; color:var(--slate);">/ {{ $product->size_gram }} gram</span>
                </div>

                <p style="color:var(--medium-brown); font-size:0.95rem; line-height:1.7; margin-bottom:20px;">
                    {{ $product->description ?: 'Kopi pilihan agroindustri Indonesia dengan kontrol mutu cupping terstandar.' }}
                </p>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:22px; background:var(--cream-lighter); padding:14px; border-radius:var(--radius-sm); border:1px solid var(--cream);">
                    <div><small style="color:var(--slate);">Asal Produk</small><br><strong>{{ $product->origin }}</strong></div>
                    <div><small style="color:var(--slate);">Tingkat Sangrai</small><br><strong>{{ $product->roast_level }} Roast</strong></div>
                    <div><small style="color:var(--slate);">Skor Cupping</small><br><strong>{{ $product->batch?->cupping_score ?? '-' }} pts</strong></div>
                    <div>
                        <small style="color:var(--slate);">Stok Kemasan</small><br>
                        <strong style="color:{{ $product->stock > 0 ? '#27AE60' : '#C0392B' }};">
                            {{ $product->stock > 0 ? $product->stock . ' pcs tersedia' : 'Habis' }}
                        </strong>
                    </div>
                </div>

                <form action="{{ route('cart.add') }}" method="POST" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <label for="qty" style="font-weight:700; font-size:0.9rem;">Jumlah:</label>
                    <input type="number" id="qty" name="qty" value="1" min="1" max="{{ max(1, $product->stock) }}" class="form-control" style="width:90px;">
                    <button type="submit" class="btn btn-primary" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                        <i class="fas fa-shopping-cart"></i> {{ $product->stock <= 0 ? 'Stok Habis' : 'Tambah ke Keranjang' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- INFORMASI DAERAH ASAL & INDIKASI GEOGRAFIS -->
    <div class="two-col-grid" style="margin-bottom: 28px;">
        <div class="summary-card" style="border-left:5px solid var(--primary);">
            <h3 style="font-size:1.15rem; color:var(--primary); margin-bottom:14px;">
                <i class="fas fa-map-marked-alt"></i> Informasi Asal Kopi Nusantara
            </h3>
            @if ($product->coffeeRegion)
                <div class="summary-row"><span>Nama Daerah Kopi</span><strong>{{ $product->coffeeRegion->name }}</strong></div>
                <div class="summary-row"><span>Kawasan</span><span>{{ $product->coffeeRegion->kawasan }}</span></div>
                <div class="summary-row"><span>Provinsi</span><strong>{{ $product->coffeeRegion->province }}</strong></div>
                <div class="summary-row"><span>Jenis Kopi</span><strong>{{ $product->coffeeRegion->coffee_type }}</strong></div>
                <div class="summary-row"><span>Daerah Panen / Wilayah</span><span style="text-align:right; max-width:60%;">{{ $product->coffeeRegion->harvest_area }}</span></div>
                @if ($product->coffeeRegion->notes)
                    <div style="margin-top:12px; padding:10px 12px; background:var(--cream-lighter); border-radius:var(--radius-sm); font-size:0.84rem; color:var(--medium-brown);">
                        <strong>Catatan Karakter Dataset:</strong> {{ $product->coffeeRegion->notes }}
                    </div>
                @endif
                <div style="margin-top:14px;">
                    <a href="{{ route('nusantara.regions.show', $product->coffeeRegion) }}" class="btn btn-outline btn-sm">
                        <i class="fas fa-compass"></i> Lihat Profil Daerah {{ $product->coffeeRegion->name }}
                    </a>
                </div>
            @else
                <p style="font-size:0.9rem; color:var(--medium-brown);">
                    Produk ini merupakan racikan/asal umum (<strong>{{ $product->origin }}</strong>) dan tidak terikat pada satu daerah kopi tunggal dalam dataset Nusantara.
                </p>
            @endif
        </div>

        <div class="summary-card" style="border-left:5px solid {{ $product->geographicalIndication ? '#27AE60' : 'var(--slate)' }};">
            <h3 style="font-size:1.15rem; color:var(--primary); margin-bottom:14px;">
                <i class="fas fa-certificate"></i> Keterkaitan Indikasi Geografis (IG)
            </h3>
            @if ($product->geographicalIndication)
                @php($gi = $product->geographicalIndication)
                <div class="summary-row"><span>Nomor IDG</span><strong>{{ $gi->idg_number }}</strong></div>
                <div class="summary-row"><span>Nama Produk IG</span><strong>{{ $gi->product_name }}</strong></div>
                <div class="summary-row"><span>Spesies</span><span>{{ $gi->species }}</span></div>
                <div class="summary-row"><span>Kabupaten / Wilayah</span><span>{{ $gi->district }}</span></div>
                <div class="summary-row"><span>Provinsi</span><span>{{ $gi->province }}</span></div>
                <div class="summary-row"><span>Tahun Pendaftaran</span><strong>{{ $gi->registration_year }}</strong></div>
                <div class="summary-row"><span>Status pada Atlas</span><span>{{ $gi->atlas_status }}</span></div>
                <div style="margin-top:14px;">
                    <a href="{{ route('nusantara.gi', ['q' => $gi->idg_number]) }}" class="btn btn-outline btn-sm">
                        <i class="fas fa-list"></i> Lihat di Direktori IG
                    </a>
                </div>
            @else
                <p style="font-size:0.9rem; color:var(--medium-brown); line-height:1.6;">
                    Produk ini <strong>belum/tidak memiliki tautan sertifikasi Indikasi Geografis (IG)</strong> pada basis data produk. Tidak semua produk kopi komersial atau blend memiliki pendaftaran IG tunggal.
                </p>
            @endif
        </div>
    </div>

    <!-- KETERTELUSURAN BATCH -->
    @if ($product->batch)
        @php($b = $product->batch)
        <div class="summary-card" style="margin-bottom: 30px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
                <h3 style="font-size:1.15rem; color:var(--primary);">
                    <i class="fas fa-barcode"></i> Ketertelusuran Batch Panen ({{ $b->code }})
                </h3>
                <a href="{{ route('traceability.index', ['code' => $b->code]) }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-route"></i> Lacak Rantai Pasok Lengkap
                </a>
            </div>
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap:12px; font-size:0.86rem;">
                <div style="padding:10px; background:var(--cream-lighter); border-radius:var(--radius-sm);">
                    <small style="color:var(--slate);">Tanggal Panen</small><br><strong>{{ $b->harvest_date->format('d M Y') }}</strong>
                </div>
                <div style="padding:10px; background:var(--cream-lighter); border-radius:var(--radius-sm);">
                    <small style="color:var(--slate);">Skor Cupping</small><br><strong>{{ $b->cupping_score }} pts ({{ $b->grade }})</strong>
                </div>
                <div style="padding:10px; background:var(--cream-lighter); border-radius:var(--radius-sm);">
                    <small style="color:var(--slate);">Aroma / Flavor</small><br><strong>{{ $b->cupping_aroma }} / {{ $b->cupping_flavor }}</strong>
                </div>
                <div style="padding:10px; background:var(--cream-lighter); border-radius:var(--radius-sm);">
                    <small style="color:var(--slate);">Acidity / Body</small><br><strong>{{ $b->cupping_acidity }} / {{ $b->cupping_body }}</strong>
                </div>
                <div style="padding:10px; background:var(--cream-lighter); border-radius:var(--radius-sm);">
                    <small style="color:var(--slate);">Sisa Stok Batch</small><br><strong>{{ number_format($b->remaining_kg, 1) }} kg</strong>
                </div>
            </div>
        </div>
    @endif

    @if ($relatedProducts->isNotEmpty())
        <h3 style="font-family:var(--font-serif); font-size:1.6rem; color:var(--primary); margin-bottom:18px;">Produk Terkait Lainnya</h3>
        <div class="product-grid">
            @foreach ($relatedProducts as $rel)
                @include('partials.product-card', ['product' => $rel])
            @endforeach
        </div>
    @endif
</div>
@endsection
