@extends('layouts.app')
@section('title', 'Lacak Mutu & Batch')

@section('content')
<div class="container" style="max-width: 960px; margin: 40px auto 70px;">
    <div style="text-align:center; margin-bottom: 30px;">
        <span style="font-size:0.85rem; font-weight:700; color:var(--slate); text-transform:uppercase;">Transparansi Kopi Agroindustri</span>
        <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:var(--primary); margin-top:4px;">
            Lacak Ketertelusuran Batch Kopi
        </h1>
        <p style="color:var(--medium-brown); max-width:620px; margin:0 auto; font-size:0.92rem;">
            Verifikasi asal-usul kebun, tanggal panen, skor cupping mutu, hingga pesanan yang menggunakan biji kopi dari batch tersebut.
        </p>
    </div>

    <div class="summary-card" style="margin-bottom: 30px;">
        <form action="{{ route('traceability.index') }}" method="GET" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            <label style="font-weight:700; color:var(--primary); font-size:1rem; flex-shrink:0;">
                <i class="fas fa-barcode"></i> Kode Batch:
            </label>
            <input type="text" name="code" value="{{ $searchCode }}" class="form-control" style="flex:1; min-width:200px;" placeholder="Contoh: B-2026-001" required>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Lacak Batch</button>
        </form>

        <div style="margin-top:14px; font-size:0.85rem; color:var(--slate); display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
            <span>Batch Tersedia:</span>
            @foreach ($allBatches as $ab)
                <a href="{{ route('traceability.index', ['code' => $ab->code]) }}" class="btn btn-outline btn-sm" style="padding:2px 10px; font-size:0.78rem;">
                    {{ $ab->code }} ({{ $ab->grade }})
                </a>
            @endforeach
        </div>
    </div>

    @if (! $batch)
        <div style="background:var(--white); border:1.5px solid var(--cream); border-radius:var(--radius-md); padding:40px; text-align:center;">
            <p style="color:var(--slate);">Batch dengan kode <strong>{{ $searchCode }}</strong> tidak ditemukan dalam sistem.</p>
        </div>
    @else
        <!-- DIAGRAM ALUR RANTAI PASOK -->
        <div class="summary-card" style="margin-bottom: 24px; background:var(--cream-light); border-left:6px solid var(--primary);">
            <h4 style="font-size:0.95rem; font-weight:700; color:var(--primary); margin-bottom:12px; text-transform:uppercase;">
                <i class="fas fa-route"></i> Alur Rantai Pasok Batch {{ $batch->code }}
            </h4>
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; font-size:0.88rem; font-weight:700; color:var(--primary);">
                <span><i class="fas fa-seedling"></i> 1. Panen ({{ $batch->harvest_date->format('d M Y') }})</span>
                <i class="fas fa-arrow-right" style="color:var(--slate);"></i>
                <span><i class="fas fa-check-double"></i> 2. QC &amp; Cupping ({{ $batch->cupping_score }} pts)</span>
                <i class="fas fa-arrow-right" style="color:var(--slate);"></i>
                <span><i class="fas fa-fire"></i> 3. Sangrai ({{ $batch->roast_level }} Roast)</span>
                <i class="fas fa-arrow-right" style="color:var(--slate);"></i>
                <span><i class="fas fa-box"></i> 4. Kemas &amp; Katalog</span>
                <i class="fas fa-arrow-right" style="color:var(--slate);"></i>
                <span><i class="fas fa-truck-fast"></i> 5. Terdistribusi ({{ $allocations->count() }} Pesanan)</span>
            </div>
        </div>

        <div class="two-col-grid" style="margin-bottom:24px;">
            <div class="summary-card">
                <h3 style="font-size:1.15rem; color:var(--primary); margin-bottom:16px; border-bottom:1.5px solid var(--cream-light); padding-bottom:8px;">
                    <i class="fas fa-info-circle"></i> Spesifikasi Hasil Panen
                </h3>
                <div class="summary-row"><span>Kode Batch</span><strong>{{ $batch->code }}</strong></div>
                <div class="summary-row"><span>Asal Kebun / Daerah</span><strong>{{ $batch->origin }}</strong></div>
                @if ($batch->coffeeRegion)
                    <div class="summary-row">
                        <span>Daerah Kopi Nusantara</span>
                        <a href="{{ route('nusantara.regions.show', $batch->coffeeRegion) }}" style="font-weight:700; text-decoration:underline;">
                            {{ $batch->coffeeRegion->name }} ({{ $batch->coffeeRegion->province }})
                        </a>
                    </div>
                @endif
                <div class="summary-row"><span>Tanggal Panen</span><span>{{ $batch->harvest_date->format('d F Y') }}</span></div>
                <div class="summary-row"><span>Berat Biji Hijau (Green Bean)</span><span>{{ $batch->green_kg }} kg</span></div>
                <div class="summary-row"><span>Susut Sangrai (Roast Loss)</span><span>{{ $batch->roast_loss_pct }} %</span></div>
                <div class="summary-row"><span>Berat Hasil Sangrai (Roasted)</span><span>{{ $batch->roasted_kg }} kg</span></div>
                <div class="summary-row"><span>Sisa Stok Tersedia</span><strong style="color:var(--primary);">{{ $batch->remaining_kg }} kg</strong></div>
                <div class="summary-row"><span>Tingkat Sangrai</span><span>{{ $batch->roast_level }} Roast</span></div>
            </div>

            <div class="summary-card">
                <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1.5px solid var(--cream-light); padding-bottom:8px; margin-bottom:16px;">
                    <h3 style="font-size:1.15rem; color:var(--primary);"><i class="fas fa-flask"></i> Penilaian Mutu Cupping</h3>
                    <span class="badge-grade grade-{{ $batch->grade }}" style="position:static;">{{ $batch->grade }}</span>
                </div>

                <div style="text-align:center; padding:12px; background:var(--cream-lighter); border-radius:var(--radius-sm); margin-bottom:16px;">
                    <div style="font-size:0.85rem; color:var(--slate);">Total Skor Cupping</div>
                    <div style="font-size:2.4rem; font-weight:800; color:var(--primary);">{{ $batch->cupping_score }}</div>
                    <div style="font-size:0.85rem; font-weight:600; color:var(--medium-brown);">
                        Status: {{ $batch->cupping_score >= 85 ? 'Specialty Grade (SCAA Standar)' : ($batch->cupping_score >= 80 ? 'Premium Grade' : 'Komersial') }}
                    </div>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; font-size:0.88rem;">
                    <div style="padding:6px 10px; background:var(--white); border:1px solid var(--cream); border-radius:var(--radius-sm); display:flex; justify-content:space-between;"><span>Aroma</span><strong>{{ $batch->cupping_aroma }}</strong></div>
                    <div style="padding:6px 10px; background:var(--white); border:1px solid var(--cream); border-radius:var(--radius-sm); display:flex; justify-content:space-between;"><span>Flavor (Rasa)</span><strong>{{ $batch->cupping_flavor }}</strong></div>
                    <div style="padding:6px 10px; background:var(--white); border:1px solid var(--cream); border-radius:var(--radius-sm); display:flex; justify-content:space-between;"><span>Aftertaste</span><strong>{{ $batch->cupping_aftertaste }}</strong></div>
                    <div style="padding:6px 10px; background:var(--white); border:1px solid var(--cream); border-radius:var(--radius-sm); display:flex; justify-content:space-between;"><span>Acidity (Keasaman)</span><strong>{{ $batch->cupping_acidity }}</strong></div>
                    <div style="padding:6px 10px; background:var(--white); border:1px solid var(--cream); border-radius:var(--radius-sm); display:flex; justify-content:space-between;"><span>Body (Kekentalan)</span><strong>{{ $batch->cupping_body }}</strong></div>
                    <div style="padding:6px 10px; background:var(--white); border:1px solid var(--cream); border-radius:var(--radius-sm); display:flex; justify-content:space-between;"><span>Balance</span><strong>{{ $batch->cupping_balance }}</strong></div>
                </div>

                @if ($batch->notes)
                    <div style="margin-top:14px; font-size:0.84rem; color:var(--medium-brown); font-style:italic;">
                        Catatan Q-Grader: "{{ $batch->notes }}"
                    </div>
                @endif
            </div>
        </div>

        <!-- SIMULATOR QC CUPPING SCAA (SCALA.JS) -->
        <div class="summary-card" id="cupping-scala-simulator" style="margin-bottom:24px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; border-bottom:1.5px solid var(--cream-light); padding-bottom:10px; margin-bottom:16px;">
                <div>
                    <h3 style="font-size:1.15rem; color:var(--primary);">
                        <i class="fas fa-sliders-h"></i> Simulator Evaluasi Mutu Cupping (Scala.js)
                    </h3>
                    <p style="font-size:0.82rem; color:var(--slate);">Uji perhitungan skor cupping &amp; klasifikasi grade SCAA secara real-time menggunakan fungsi murni Scala.js.</p>
                </div>
                <span id="sim-grade-badge" class="badge-grade grade-{{ $batch->grade }}" style="position:static;">{{ $batch->grade }}</span>
            </div>

            <div id="sim-error-box" class="alert-box alert-error" style="display:none; margin-bottom:14px;"></div>

            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(135px, 1fr)); gap:12px; margin-bottom:16px;">
                <div>
                    <label style="font-size:0.8rem; font-weight:600; display:block; margin-bottom:4px;">Aroma (0-10)</label>
                    <input type="number" step="0.1" min="0" max="10" id="sim-aroma" value="{{ $batch->cupping_aroma }}" class="form-control">
                </div>
                <div>
                    <label style="font-size:0.8rem; font-weight:600; display:block; margin-bottom:4px;">Flavor (0-10)</label>
                    <input type="number" step="0.1" min="0" max="10" id="sim-flavor" value="{{ $batch->cupping_flavor }}" class="form-control">
                </div>
                <div>
                    <label style="font-size:0.8rem; font-weight:600; display:block; margin-bottom:4px;">Aftertaste (0-10)</label>
                    <input type="number" step="0.1" min="0" max="10" id="sim-aftertaste" value="{{ $batch->cupping_aftertaste }}" class="form-control">
                </div>
                <div>
                    <label style="font-size:0.8rem; font-weight:600; display:block; margin-bottom:4px;">Acidity (0-10)</label>
                    <input type="number" step="0.1" min="0" max="10" id="sim-acidity" value="{{ $batch->cupping_acidity }}" class="form-control">
                </div>
                <div>
                    <label style="font-size:0.8rem; font-weight:600; display:block; margin-bottom:4px;">Body (0-10)</label>
                    <input type="number" step="0.1" min="0" max="10" id="sim-body" value="{{ $batch->cupping_body }}" class="form-control">
                </div>
                <div>
                    <label style="font-size:0.8rem; font-weight:600; display:block; margin-bottom:4px;">Balance (0-10)</label>
                    <input type="number" step="0.1" min="0" max="10" id="sim-balance" value="{{ $batch->cupping_balance }}" class="form-control">
                </div>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; padding:12px 16px; background:var(--cream-lighter); border-radius:var(--radius-sm); border:1px solid var(--cream);">
                <div>
                    <span style="font-size:0.82rem; color:var(--slate);">Total Skor Simulasi:</span>
                    <strong id="sim-total-score" style="font-size:1.35rem; color:var(--primary); margin-left:6px;">{{ $batch->cupping_score }}</strong>
                    <span id="sim-standard-note" style="font-size:0.82rem; color:var(--medium-brown); margin-left:8px;"></span>
                </div>
                <div style="font-size:0.84rem; color:var(--primary-dark);">
                    Atribut Terkuat: <strong id="sim-strongest-attr">-</strong>
                </div>
            </div>
        </div>

        <div class="table-card">
            <h3 style="font-size:1.15rem; color:var(--primary); margin-bottom:16px;">
                <i class="fas fa-boxes-packing"></i> Riwayat Distribusi Pesanan (FIFO)
            </h3>
            @if ($allocations->isEmpty())
                <p style="color:var(--slate); font-size:0.9rem;">Batch ini belum pernah dialokasikan ke pesanan manapun.</p>
            @else
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal Pesanan</th>
                            <th>Jumlah Alokasi</th>
                            <th>Status Pesanan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($allocations as $al)
                            <tr>
                                <td><strong>{{ $al->order->order_code }}</strong></td>
                                <td>{{ $al->order->customer_name }}</td>
                                <td>{{ $al->order->created_at?->format('d M Y, H:i') }} WIB</td>
                                <td><strong>{{ number_format($al->qty_kg, 3) }} kg</strong></td>
                                <td><span class="badge-status status-{{ $al->order->status }}">{{ $al->order->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @endif
</div>
@endsection
