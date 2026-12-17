@extends('layouts.app')
@section('title', 'Admin - Kelola Produk Kopi')

@section('content')
<div class="container" style="margin: 36px auto 70px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 24px; flex-wrap:wrap; gap:12px;">
        <div>
            <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:var(--primary);">
                <i class="fas fa-box-open"></i> Kelola Produk Katalog Toko
            </h1>
            <p style="color:var(--slate); font-size:0.92rem;">
                Hubungkan batch sangrai dan daerah kopi Indonesia dari dataset ke produk siap jual di katalog.
            </p>
        </div>
        <div style="display:flex; gap:10px;">
            <a href="{{ route('catalog.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> Pratinjau Toko</a>
            <a href="{{ route('admin.batches.index') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Input Batch Baru</a>
        </div>
    </div>

    <div class="admin-split-grid">
        <!-- TABEL PRODUK AKTIF -->
        <div class="table-card" style="margin:0;">
            <h3 style="font-size:1.15rem; color:var(--primary); margin-bottom:16px;">Daftar Produk Aktif ({{ $products->count() }})</h3>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Kopi &amp; Asal Dataset</th>
                        <th>Batch &amp; Grade</th>
                        <th>Harga (Rp)</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $p)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <img src="{{ asset($p->image) }}" alt="{{ $p->name }}" style="width:42px; height:42px; border-radius:var(--radius-sm); object-fit:cover;" onerror="this.src='{{ asset('assets/images/products/product-oolong.png') }}'">
                                    <div>
                                        <strong>{{ $p->name }}</strong>
                                        <div style="font-size:0.75rem; color:var(--slate);">{{ $p->size_gram }}g &bull; {{ $p->roast_level }} Roast</div>
                                        @if ($p->coffeeRegion)
                                            <div style="font-size:0.73rem; color:var(--primary);">
                                                <i class="fas fa-map-pin"></i> {{ $p->coffeeRegion->name }} ({{ $p->coffeeRegion->province }}, {{ $p->coffeeRegion->coffee_type }})
                                            </div>
                                        @endif
                                        @if ($p->geographicalIndication)
                                            <span class="badge-ig" style="margin-top:2px;">IG: {{ $p->geographicalIndication->idg_number }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-grade grade-{{ $p->grade }}" style="position:static; font-size:0.7rem;">{{ $p->grade }}</span>
                                <div style="font-size:0.75rem; color:var(--medium-brown); margin-top:2px;">
                                    Batch: <strong>{{ $p->batch?->code ?? 'Umum' }}</strong>
                                </div>
                            </td>
                            <td colspan="2">
                                <form action="{{ route('admin.products.update', $p) }}" method="POST" style="margin:0; display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="price" value="{{ (int) $p->price }}" step="1000" class="form-control" style="width:95px; padding:4px 6px; font-size:0.8rem;" title="Harga">
                                    <input type="number" name="stock" value="{{ $p->stock }}" class="form-control" style="width:62px; padding:4px 6px; font-size:0.8rem;" title="Stok">
                                    <button type="submit" class="btn btn-secondary btn-sm" style="padding:4px 8px;" title="Simpan Perubahan"><i class="fas fa-save"></i></button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.products.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $p->name }} dari katalog?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color:#C0392B; background:none; border:none; cursor:pointer; font-size:1rem;" title="Hapus Produk">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- FORM TAMBAH PRODUK BARU + INTEGRASI DATASET KOPI INDONESIA -->
        <div class="summary-card">
            <h3 style="font-size:1.15rem; color:var(--primary); margin-bottom:16px; border-bottom:1.5px solid var(--cream-light); padding-bottom:8px;">
                <i class="fas fa-plus-circle"></i> Tambah Produk Baru
            </h3>

            <form action="{{ route('admin.products.store') }}" method="POST">
                @csrf

                <div class="filter-group">
                    <label>Nama Produk Kemasan *</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Contoh: Kerinci Honey Reserve 250g" required>
                </div>

                <!-- PILIH DAERAH ASAL KOPI INDONESIA (AUTO-FILL PROVINSI & JENIS KOPI) -->
                <div class="filter-group">
                    <label>Daerah Asal Kopi Indonesia (Dataset)</label>
                    <select name="coffee_region_id" id="product_region_select" class="form-control" onchange="onRegionSelect(this)">
                        <option value="">-- Tidak terikat daerah tunggal (misal Blend) --</option>
                        @foreach ($regions as $reg)
                            <option value="{{ $reg->id }}"
                                data-province="{{ $reg->province }}"
                                data-type="{{ $reg->coffee_type }}"
                                data-kawasan="{{ $reg->kawasan }}"
                                data-area="{{ $reg->harvest_area }}"
                                data-ig-ids="{{ $reg->geographicalIndications->pluck('id')->implode(',') }}"
                                {{ old('coffee_region_id') == $reg->id ? 'selected' : '' }}>
                                {{ $reg->name }} ({{ $reg->province }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="regionAutoPreview" style="display:none; background:var(--cream-lighter); border:1px solid var(--cream); border-left:4px solid var(--primary); padding:10px 12px; border-radius:var(--radius-sm); margin-bottom:16px; font-size:0.83rem;">
                    <strong>Info Otomatis dari Dataset:</strong><br>
                    Provinsi: <span id="pvProv" style="font-weight:700;">-</span> &bull;
                    Jenis Kopi: <span id="pvType" style="font-weight:700;">-</span><br>
                    Kawasan: <span id="pvKawasan">-</span> &bull; Wilayah: <span id="pvArea">-</span>
                </div>

                <!-- KETERKAITAN INDIKASI GEOGRAFIS (OPSIONAL, TIDAK OTOMATIS DIANGGAP SEMUA PUNYA IG) -->
                <div class="filter-group">
                    <label>Sertifikat Indikasi Geografis (Opsional — hanya jika berlaku)</label>
                    <select name="coffee_geographical_indication_id" id="product_ig_select" class="form-control">
                        <option value="">-- Tidak Ada / Belum Tertaut IG --</option>
                        @foreach ($geographicalIndications as $gi)
                            <option value="{{ $gi->id }}" data-region-id="{{ $gi->coffee_region_id ?? '' }}" {{ old('coffee_geographical_indication_id') == $gi->id ? 'selected' : '' }}>
                                {{ $gi->idg_number }} — {{ $gi->product_name }} ({{ $gi->province }}, {{ $gi->registration_year }})
                            </option>
                        @endforeach
                    </select>
                    <small style="color:var(--slate); font-size:0.75rem;">Biarkan kosong jika produk bukan single origin bersertifikat IG spesifik.</small>
                </div>

                <div class="filter-group">
                    <label>Pilih Batch Asal Panen (M2 &rarr; M1)</label>
                    <select name="batch_id" class="form-control">
                        <option value="">-- Tanpa Batch Spesifik (Grade Default Premium) --</option>
                        @foreach ($batches as $b)
                            <option value="{{ $b->id }}" {{ old('batch_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->code }} — {{ $b->origin }} (Grade {{ $b->grade }}, Cupping {{ $b->cupping_score }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="two-col-grid" style="gap:12px;">
                    <div class="filter-group">
                        <label>Kategori</label>
                        <select name="category" class="form-control">
                            <option value="Single Origin">Single Origin</option>
                            <option value="House Blend">House Blend</option>
                            <option value="Commercial Grade">Commercial Grade</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Label Asal Manual (jika tanpa daerah)</label>
                        <input type="text" name="origin" value="{{ old('origin') }}" class="form-control" placeholder="Otomatis dari daerah jika dipilih">
                    </div>
                </div>

                <div class="two-col-grid" style="gap:12px;">
                    <div class="filter-group">
                        <label>Ukuran Kemasan</label>
                        <select name="size_gram" class="form-control">
                            <option value="250" selected>250 Gram</option>
                            <option value="500">500 Gram</option>
                            <option value="1000">1 Kilogram (1.000g)</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Tingkat Sangrai</label>
                        <select name="roast_level" class="form-control">
                            <option value="Light">Light Roast</option>
                            <option value="Medium" selected>Medium Roast</option>
                            <option value="Dark">Dark Roast</option>
                        </select>
                    </div>
                </div>

                <div class="two-col-grid" style="gap:12px;">
                    <div class="filter-group">
                        <label>Harga Jual (Rp) *</label>
                        <input type="number" name="price" value="{{ old('price', 85000) }}" step="1000" class="form-control" required>
                    </div>
                    <div class="filter-group">
                        <label>Jumlah Stok Awal *</label>
                        <input type="number" name="stock" value="{{ old('stock', 25) }}" class="form-control" required>
                    </div>
                </div>

                <div class="filter-group">
                    <label>Pilih Gambar Canister / Kopi</label>
                    <select name="image" class="form-control">
                        <option value="assets/images/products/product-oolong.png">Canister Oolong Green</option>
                        <option value="assets/images/products/product-jasmine.png">Canister Jasmine Terracotta</option>
                        <option value="assets/images/products/product-chamomile.png">Canister Chamomile Beige</option>
                        <option value="assets/images/products/product-darjeeling.png">Canister Darjeeling Gold</option>
                        <option value="assets/images/products/product-oolong2.jpg">Foto Kopi &amp; Canister 1</option>
                        <option value="assets/images/products/product-jasmine2.jpg">Foto Kopi &amp; Canister 2</option>
                        <option value="assets/images/products/product-chamomile2.jpg">Foto Kopi &amp; Canister 3</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Deskripsi &amp; Flavor Notes</label>
                    <textarea name="description" rows="2" class="form-control" placeholder="Aroma bunga melati, rasa manis gula kelapa, clean finish...">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-check"></i> Terbitkan ke Katalog Toko
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function onRegionSelect(select) {
    const opt = select.options[select.selectedIndex];
    const box = document.getElementById('regionAutoPreview');
    if (opt && opt.value) {
        box.style.display = 'block';
        document.getElementById('pvProv').innerText = opt.dataset.province || '-';
        document.getElementById('pvType').innerText = opt.dataset.type || '-';
        document.getElementById('pvKawasan').innerText = opt.dataset.kawasan || '-';
        document.getElementById('pvArea').innerText = opt.dataset.area || '-';
    } else {
        box.style.display = 'none';
    }
}
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('product_region_select');
    if (sel) onRegionSelect(sel);
});
</script>
@endpush
