@extends('layouts.app')
@section('title', 'Admin - Kelola Pesanan')

@section('content')
<div class="container" style="margin: 36px auto 70px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom: 24px;">
        <div>
            <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:var(--primary);">
                <i class="fas fa-clipboard-list"></i> Manajemen Pesanan
            </h1>
            <p style="color:var(--slate); font-size:0.92rem;">Pantau pesanan masuk, alur pengemasan, pengiriman, dan riwayat alokasi batch FIFO.</p>
        </div>
        <div style="display:flex; gap:10px;">
            <a href="{{ route('admin.batches.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-boxes-stacked"></i> Batch &amp; Stok</a>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-primary btn-sm"><i class="fas fa-chart-line"></i> Laporan Laba</a>
        </div>
    </div>

    <div class="table-card">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Item &amp; Batch</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                    <th style="width:190px;">Aksi Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $o)
                    @php($nextSt = \App\Services\CoffeeAgroService::nextStatus($o->status))
                    <tr>
                        <td>
                            <strong>{{ $o->order_code }}</strong>
                            <div style="font-size:0.75rem; color:var(--slate);">Zona: {{ $o->shipping_zone }}</div>
                        </td>
                        <td>{{ $o->created_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            <strong>{{ $o->customer_name }}</strong>
                            <div style="font-size:0.78rem; color:var(--medium-brown);">{{ $o->customer_phone }}</div>
                        </td>
                        <td>
                            <ul style="list-style:none; font-size:0.83rem;">
                                @foreach ($o->items as $it)
                                    <li>&bull; {{ $it->product_name }} (x{{ $it->qty }})</li>
                                @endforeach
                            </ul>
                            @if ($o->allocations->isNotEmpty())
                                <div style="font-size:0.74rem; color:var(--primary); margin-top:4px;">
                                    Batch:
                                    @foreach ($o->allocations as $al)
                                        {{ $al->batch_code }} ({{ number_format($al->qty_kg, 2) }}kg)
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td><strong style="color:var(--primary);">{{ \App\Services\CoffeeAgroService::formatRupiah($o->total) }}</strong></td>
                        <td><span class="badge-status status-{{ $o->status }}">{{ $o->status }}</span></td>
                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                @if ($nextSt)
                                    <form action="{{ route('admin.orders.advance', $o) }}" method="POST" style="margin:0;">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm" title="Lanjut ke {{ $nextSt }}">
                                            {{ $nextSt }} &rarr;
                                        </button>
                                    </form>
                                @endif

                                @if ($o->status !== 'Selesai' && $o->status !== 'Dibatalkan')
                                    <form action="{{ route('admin.orders.cancel', $o) }}" method="POST" style="margin:0;" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?');">
                                        @csrf
                                        <button type="submit" class="btn btn-outline btn-sm" style="color:#C0392B; border-color:#C0392B;" title="Batalkan Pesanan">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('orders.success', $o) }}" class="btn btn-secondary btn-sm" title="Lihat Struk/Invoice">
                                    <i class="fas fa-print"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; padding:30px;">Belum ada pesanan yang tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
