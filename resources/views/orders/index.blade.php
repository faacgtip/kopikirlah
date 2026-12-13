@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<div class="container" style="max-width: 960px; margin: 40px auto 70px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 24px; flex-wrap:wrap; gap:12px;">
        <div>
            <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:var(--primary);">
                <i class="fas fa-box-open"></i> Riwayat &amp; Status Pesanan Saya
            </h1>
            <p style="color:var(--slate); font-size:0.92rem;">
                Pantau proses transaksi, bukti pembayaran QRIS, alur pengemasan, hingga pengiriman.
            </p>
        </div>
        <a href="{{ route('catalog.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-coffee"></i> Pesan Kopi Lagi</a>
    </div>

    <div class="summary-card" style="margin-bottom: 26px;">
        <form action="{{ route('orders.mine') }}" method="GET" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            <label style="font-weight:700; color:var(--primary); font-size:0.95rem; flex-shrink:0;">
                <i class="fas fa-search"></i> Cari Pesanan:
            </label>
            <input type="text" name="order_code" value="{{ $searchOrder }}" class="form-control" style="flex:1; min-width:220px;" placeholder="Masukkan Kode Pesanan (ORD-2026-...) atau Nomor HP">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Cek Pesanan</button>
            @if ($searchOrder !== '')
                <a href="{{ route('orders.mine') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>
    </div>

    @if ($orders->isEmpty())
        <div style="background:var(--white); border:1.5px solid var(--cream); border-radius:var(--radius-md); padding:50px; text-align:center;">
            <i class="fas fa-receipt" style="font-size:3rem; color:var(--cream); margin-bottom:14px;"></i>
            <h3 style="color:var(--primary); margin-bottom:8px;">Pesanan Tidak Ditemukan</h3>
            <p style="color:var(--slate); font-size:0.9rem;">Pastikan kode pesanan atau nomor handphone yang Anda masukkan sudah benar.</p>
        </div>
    @else
        <div style="display:flex; flex-direction:column; gap:20px;">
            @foreach ($orders as $ord)
                <div class="summary-card" style="border-left:5px solid var(--primary);">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px; border-bottom:1.5px solid var(--cream-light); padding-bottom:12px; margin-bottom:14px;">
                        <div>
                            <span style="font-size:0.8rem; color:var(--slate); text-transform:uppercase; font-weight:700;">Pesanan Kopi</span>
                            <h3 style="color:var(--primary); font-size:1.25rem;">{{ $ord->order_code }}</h3>
                            <div style="font-size:0.82rem; color:var(--medium-brown);">
                                <i class="fas fa-calendar-alt"></i> {{ $ord->created_at?->format('d M Y, H:i') }} WIB &bull; Penerima: <strong>{{ $ord->customer_name }}</strong>
                            </div>
                        </div>
                        <div style="text-align:right;">
                            <span class="badge-status status-{{ $ord->status }}" style="font-size:0.85rem; padding:6px 14px;">{{ $ord->status }}</span>
                            <div style="font-size:1.15rem; font-weight:800; color:var(--primary); margin-top:6px;">
                                {{ \App\Services\CoffeeAgroService::formatRupiah($ord->total) }}
                            </div>
                        </div>
                    </div>

                    <div style="margin-bottom:18px; padding:12px; background:var(--cream-lighter); border-radius:var(--radius-sm);">
                        <div style="font-size:0.78rem; font-weight:700; color:var(--slate); margin-bottom:8px; text-transform:uppercase;">Status Alur Transaksi:</div>
                        @if ($ord->status === 'Dibatalkan')
                            <span style="color:#C0392B; font-weight:700;"><i class="fas fa-times-circle"></i> Pesanan Dibatalkan</span>
                        @else
                            <div style="display:flex; justify-content:space-between; font-size:0.82rem; font-weight:600; color:var(--medium-brown); flex-wrap:wrap; gap:6px;">
                                <span style="{{ in_array($ord->status, ['Baru','Dibayar','Dikemas','Dikirim','Selesai']) ? 'color:#27AE60; font-weight:800;' : '' }}"><i class="fas fa-check-circle"></i> 1. Baru (QRIS)</span> &rarr;
                                <span style="{{ in_array($ord->status, ['Dibayar','Dikemas','Dikirim','Selesai']) ? 'color:#27AE60; font-weight:800;' : '' }}"><i class="fas fa-check-circle"></i> 2. Dibayar</span> &rarr;
                                <span style="{{ in_array($ord->status, ['Dikemas','Dikirim','Selesai']) ? 'color:#27AE60; font-weight:800;' : '' }}"><i class="fas fa-box"></i> 3. Dikemas</span> &rarr;
                                <span style="{{ in_array($ord->status, ['Dikirim','Selesai']) ? 'color:#27AE60; font-weight:800;' : '' }}"><i class="fas fa-truck"></i> 4. Dikirim</span> &rarr;
                                <span style="{{ $ord->status === 'Selesai' ? 'color:#27AE60; font-weight:800;' : '' }}"><i class="fas fa-flag-checkered"></i> 5. Selesai</span>
                            </div>
                        @endif
                    </div>

                    <div style="margin-bottom:14px;">
                        <ul style="list-style:none; font-size:0.88rem;">
                            @foreach ($ord->items as $it)
                                <li style="padding:6px 0; border-bottom:1px dotted var(--cream); display:flex; justify-content:space-between;">
                                    <span><strong>{{ $it->product_name }}</strong> ({{ $it->grade }}, {{ $it->weight_gram }}g) &times; {{ $it->qty }}</span>
                                    <span>{{ \App\Services\CoffeeAgroService::formatRupiah($it->subtotal) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; border-top:1px solid var(--cream-light); padding-top:10px;">
                        <div style="font-size:0.8rem; color:var(--primary);">
                            <i class="fas fa-seedling"></i> Batch Asal:
                            @forelse ($ord->allocations as $al)
                                <a href="{{ route('traceability.index', ['code' => $al->batch_code]) }}" style="font-weight:700; text-decoration:underline;">
                                    {{ $al->batch_code }}
                                </a>
                            @empty
                                <span>Batch Umum</span>
                            @endforelse
                        </div>

                        <div style="display:flex; gap:8px;">
                            @if ($ord->status === 'Baru')
                                <a href="{{ route('checkout.qris', $ord) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-qrcode"></i> Bayar QRIS
                                </a>
                            @endif
                            <a href="{{ route('orders.success', $ord) }}" class="btn btn-outline btn-sm">
                                <i class="fas fa-file-invoice"></i> Lihat Invoice
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
