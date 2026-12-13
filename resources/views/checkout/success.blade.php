@extends('layouts.app')
@section('title', 'Detail Transaksi ' . $order->order_code)

@section('content')
<div class="container" style="max-width: 840px; margin: 40px auto 70px;">
    <div style="text-align:center; margin-bottom: 30px;">
        <div style="background:#27AE60; color:#FFF; width:64px; height:64px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:2rem; margin-bottom:14px; box-shadow:var(--shadow-md);">
            <i class="fas fa-check"></i>
        </div>
        <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:var(--primary); margin-bottom:6px;">
            Terima Kasih Atas Pesanan Anda!
        </h1>
        <p style="color:var(--slate); font-size:0.95rem;">
            Kode Pesanan: <strong>{{ $order->order_code }}</strong> &bull; Status: <span class="badge-status status-{{ $order->status }}">{{ $order->status }}</span>
        </p>
    </div>

    <div class="summary-card" style="margin-bottom: 24px;">
        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1.5px solid var(--cream-light); padding-bottom:12px; margin-bottom:16px;">
            <h3 style="color:var(--primary); font-size:1.15rem;"><i class="fas fa-receipt"></i> Rincian Pembelian</h3>
            <span style="font-size:0.85rem; color:var(--slate);">{{ $order->created_at?->format('d F Y, H:i') }} WIB</span>
        </div>

        <table class="custom-table" style="margin-bottom: 16px;">
            <thead>
                <tr>
                    <th>Produk Kopi</th>
                    <th>Grade</th>
                    <th style="text-align:center;">Qty</th>
                    <th>Harga Satuan</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td><strong>{{ $item->product_name }}</strong> ({{ $item->weight_gram }}g)</td>
                        <td><span class="badge-grade grade-{{ $item->grade }}" style="position:static;">{{ $item->grade }}</span></td>
                        <td style="text-align:center;">{{ $item->qty }}</td>
                        <td>{{ \App\Services\CoffeeAgroService::formatRupiah($item->price) }}</td>
                        <td style="text-align:right;"><strong>{{ \App\Services\CoffeeAgroService::formatRupiah($item->subtotal) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="max-width: 380px; margin-left:auto;">
            <div class="summary-row">
                <span>Subtotal Produk</span>
                <span>{{ \App\Services\CoffeeAgroService::formatRupiah($order->subtotal) }}</span>
            </div>
            @if ($order->discount > 0)
                <div class="summary-row" style="color:#27AE60;">
                    <span>Diskon Kupon ({{ $order->coupon_code }})</span>
                    <span>- {{ \App\Services\CoffeeAgroService::formatRupiah($order->discount) }}</span>
                </div>
            @endif
            <div class="summary-row">
                <span>Ongkir ({{ $order->shipping_zone }})</span>
                <span>{{ \App\Services\CoffeeAgroService::formatRupiah($order->shipping_cost) }}</span>
            </div>
            <div class="summary-row">
                <span>Pajak PPN 11%</span>
                <span>{{ \App\Services\CoffeeAgroService::formatRupiah($order->tax) }}</span>
            </div>
            <div class="summary-row total">
                <span>TOTAL DIBAYAR</span>
                <span>{{ \App\Services\CoffeeAgroService::formatRupiah($order->total) }}</span>
            </div>
        </div>
    </div>

    <div class="summary-card" style="border-left: 6px solid var(--primary); margin-bottom:24px;">
        <h3 style="color:var(--primary); font-size:1.15rem; margin-bottom:12px;">
            <i class="fas fa-seedling"></i> Ketertelusuran Batch Hasil Panen (Traceability)
        </h3>
        <p style="font-size:0.86rem; color:var(--medium-brown); margin-bottom:16px;">
            Pesanan Anda secara otomatis dialokasikan dari stok batch panen tertua (prinsip FIFO agroindustri) untuk menjamin kesegaran sangrai:
        </p>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:14px;">
            @foreach ($order->allocations as $al)
                <div style="background:var(--cream-lighter); border:1px solid var(--cream); border-radius:var(--radius-sm); padding:12px;">
                    <div style="font-weight:700; color:var(--primary); font-size:0.95rem; margin-bottom:4px;">
                        <i class="fas fa-barcode"></i> Batch {{ $al->batch_code }}
                    </div>
                    <div style="font-size:0.82rem; color:var(--medium-brown); line-height:1.5;">
                        Asal Kebun: <strong>{{ $al->batch?->origin ?? 'Agroindustri Nusantara' }}</strong><br>
                        Tanggal Panen: {{ $al->batch?->harvest_date?->format('d M Y') ?? '-' }}<br>
                        Skor Cupping: <strong>{{ $al->batch?->cupping_score ?? '-' }} pts</strong> ({{ $al->batch?->grade ?? '-' }})<br>
                        Alokasi: {{ number_format($al->qty_kg, 3) }} kg
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="summary-card" style="margin-bottom:30px;">
        <h3 style="color:var(--primary); font-size:1.15rem; margin-bottom:12px;">
            <i class="fas fa-truck"></i> Informasi Pengiriman
        </h3>
        <p style="font-size:0.9rem; margin-bottom:4px;"><strong>Penerima:</strong> {{ $order->customer_name }} ({{ $order->customer_phone }})</p>
        <p style="font-size:0.9rem; margin-bottom:4px;"><strong>Alamat:</strong> {{ $order->customer_address }}</p>
        <p style="font-size:0.9rem;"><strong>Zona:</strong> {{ $order->shipping_zone }}</p>
    </div>

    <div style="text-align:center; display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
        <button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> Cetak Struk / Invoice</button>
        <a href="{{ route('orders.mine') }}" class="btn btn-outline"><i class="fas fa-receipt"></i> Pesanan Saya</a>
        <a href="{{ route('catalog.index') }}" class="btn btn-primary"><i class="fas fa-coffee"></i> Belanja Kopi Lain</a>
    </div>
</div>
@endsection
