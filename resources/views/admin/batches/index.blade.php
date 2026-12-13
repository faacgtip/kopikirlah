@extends('layouts.app')
@section('title', 'Admin - Batch & Stok')

@section('content')
<div class="container" style="margin: 36px auto 70px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom: 24px;">
        <div>
            <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:var(--primary);">
                <i class="fas fa-boxes-stacked"></i> Batch Hasil Panen &amp; Pascapanen
            </h1>
            <p style="color:var(--slate); font-size:0.92rem;">Kelola penerimaan biji hijau (green bean), grading mutu otomatis, roasting, dan pemantauan stok FIFO.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-box-open"></i> Kelola Produk</a>
    </div>

    <div class="admin-split-grid">
        <div class="table-card" style="margin:0;">
            <h3 style="font-size:1.15rem; color:var(--primary); margin-bottom:16px;">Daftar Stok Batch Kopi ({{ $batches->count() }})</h3>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Kode Batch</th>
                        <th>Asal</th>
                        <th>Green (kg)</th>
                        <th>Skor</th>
                        <th>Grade</th>
                        <th>Sisa Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($batches as $b)
                        <tr>
                            <td><strong>{{ $b->code }}</strong><div style="font-size:0.74rem; color:var(--slate);">{{ $b->harvest_date->format('d/m/Y') }}</div></td>
                            <td>
                                {{ $b->origin }}
                                @if ($b->coffeeRegion)
                                    <div style="font-size:0.74rem; color:var(--slate);">{{ $b->coffeeRegion->coffee_type }} &bull; {{ $b->coffeeRegion->province }}</div>
                                @endif
                            </td>
                            <td>{{ $b->green_kg }} kg</td>
                            <td><strong>{{ $b->cupping_score }}</strong></td>
                            <td><span class="badge-grade grade-{{ $b->grade }}" style="position:static;">{{ $b->grade }}</span></td>
                            <td>
                                <strong style="color: {{ $b->remaining_kg <= 20 ? '#C0392B' : 'var(--primary)' }};">
                                    {{ number_format($b->remaining_kg, 1) }} kg
                                </strong>
                            </td>
                            <td>
                                <a href="{{ route('traceability.index', ['code' => $b->code]) }}" class="btn btn-outline btn-sm" title="Lacak Alur" style="padding:4px 8px;">
                                    <i class="fas fa-route"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="summary-card">
            <h3 style="font-size:1.15rem; color:var(--primary); margin-bottom:16px; border-bottom:1.5px solid var(--cream-light); padding-bottom:8px;">
                <i class="fas fa-plus-circle"></i> Input Batch Baru
            </h3>

            <form action="{{ route('admin.batches.store') }}" method="POST" id="batchForm">
                @csrf

                <div class="filter-group">
                    <label>Referensi Daerah Kopi Nusantara (Opsional)</label>
                    <select name="coffee_region_id" id="batch_region_select" class="form-control" onchange="syncBatchOrigin(this)">
                        <option value="">-- Pilih Daerah dari Dataset (atau isi manual) --</option>
                        @foreach ($regions as $reg)
                            <option value="{{ $reg->id }}" data-origin="{{ $reg->name }}, {{ $reg->province }}" {{ old('coffee_region_id') == $reg->id ? 'selected' : '' }}>
                                {{ $reg->name }} — {{ $reg->coffee_type }} ({{ $reg->province }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Asal Kebun / Daerah *</label>
                    <input type="text" name="origin" id="batch_origin" value="{{ old('origin') }}" class="form-control" placeholder="Contoh: Gayo, Aceh" required>
                </div>

                <div class="two-col-grid" style="gap:12px;">
                    <div class="filter-group">
                        <label>Berat Green Bean (kg) *</label>
                        <input type="number" step="0.1" name="green_kg" id="green_kg" value="{{ old('green_kg', 200) }}" class="form-control" required oninput="calculatePreview()">
                    </div>
                    <div class="filter-group">
                        <label>Tanggal Panen *</label>
                        <input type="date" name="harvest_date" value="{{ old('harvest_date', date('Y-m-d')) }}" class="form-control" required>
                    </div>
                </div>

                <div class="two-col-grid" style="gap:12px;">
                    <div class="filter-group">
                        <label>Harga Beli / kg (Rp)</label>
                        <input type="number" name="buy_price_per_kg" value="{{ old('buy_price_per_kg', 70000) }}" class="form-control" required>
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

                <div class="filter-group" style="background:var(--cream-lighter); padding:12px; border-radius:var(--radius-sm); border:1px solid var(--cream);">
                    <label style="margin-bottom:8px; color:var(--primary);">
                        <i class="fas fa-flask"></i> Skor Cupping (Skala 0 - 10)
                    </label>
                    <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:8px;">
                        @foreach ([
                            'cupping_aroma' => ['id' => 'sc_aroma', 'label' => 'Aroma'],
                            'cupping_flavor' => ['id' => 'sc_flavor', 'label' => 'Flavor'],
                            'cupping_aftertaste' => ['id' => 'sc_aftertaste', 'label' => 'Aftertaste'],
                            'cupping_acidity' => ['id' => 'sc_acidity', 'label' => 'Acidity'],
                            'cupping_body' => ['id' => 'sc_body', 'label' => 'Body'],
                            'cupping_balance' => ['id' => 'sc_balance', 'label' => 'Balance'],
                        ] as $field => $meta)
                            <div>
                                <span style="font-size:0.75rem;">{{ $meta['label'] }}</span>
                                <input type="number" step="0.1" min="0" max="10" name="{{ $field }}" id="{{ $meta['id'] }}" value="{{ old($field, 8.5) }}" class="form-control" oninput="calculatePreview()">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="filter-group">
                    <label>Susut Roasting (%)</label>
                    <input type="number" step="0.1" name="roast_loss_pct" id="roast_loss_pct" value="{{ old('roast_loss_pct', 15.0) }}" class="form-control" oninput="calculatePreview()">
                </div>

                <div class="filter-group">
                    <label>Catatan Cupper / Karakter Rasa</label>
                    <textarea name="notes" rows="2" class="form-control" placeholder="Floral notes, brown sugar, caramel...">{{ old('notes') }}</textarea>
                </div>

                <div style="background:var(--cream-light); border-left:4px solid var(--primary); padding:10px 14px; border-radius:var(--radius-sm); margin-bottom:16px; font-size:0.86rem;">
                    <strong>Pratinjau Otomatis:</strong><br>
                    Skor Cupping: <span id="pvScore" style="font-weight:700;">85.0</span> &bull;
                    Grade: <span id="pvGrade" style="font-weight:700; color:var(--grade-specialty);">Specialty</span><br>
                    Est. Hasil Sangrai: <span id="pvRoasted" style="font-weight:700;">-</span>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-calculator"></i> Hitung Grade &amp; Simpan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function syncBatchOrigin(select) {
    const opt = select.options[select.selectedIndex];
    const originInput = document.getElementById('batch_origin');
    if (opt && opt.dataset.origin) {
        originInput.value = opt.dataset.origin;
    }
}

function calculatePreview() {
    const ids = ['sc_aroma', 'sc_flavor', 'sc_aftertaste', 'sc_acidity', 'sc_body', 'sc_balance'];
    const sum = ids.reduce((acc, id) => acc + (parseFloat(document.getElementById(id).value) || 0), 0);
    const score = ((sum / 6) * 10).toFixed(1);

    let grade = 'Komersial';
    let gradeColor = '#8B5A2B';
    if (score >= 85) {
        grade = 'Specialty';
        gradeColor = '#B8860B';
    } else if (score >= 80) {
        grade = 'Premium';
        gradeColor = '#2E6B9E';
    }

    document.getElementById('pvScore').innerText = score;
    const pvGrade = document.getElementById('pvGrade');
    pvGrade.innerText = grade;
    pvGrade.style.color = gradeColor;

    const greenKg = parseFloat(document.getElementById('green_kg').value) || 0;
    const lossPct = parseFloat(document.getElementById('roast_loss_pct').value) || 15;
    const roasted = (greenKg * (1 - (lossPct / 100))).toFixed(1);
    document.getElementById('pvRoasted').innerText = roasted + ' kg';
}
document.addEventListener('DOMContentLoaded', calculatePreview);
</script>
@endpush
