@extends('layouts.app')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="container" style="margin: 40px auto 60px;">
    <h1 style="font-family:var(--font-serif); color:var(--primary); font-size:2.2rem; margin-bottom: 24px;">
        <i class="fas fa-shopping-cart"></i> Keranjang &amp; Checkout
    </h1>

    @if (empty($cart))
        <div style="background:var(--white); border:1.5px solid var(--cream); border-radius:var(--radius-md); padding:60px 20px; text-align:center;">
            <i class="fas fa-mug-hot" style="font-size:3.5rem; color:var(--cream); margin-bottom:16px;"></i>
            <h2 style="color:var(--primary); margin-bottom:8px;">Keranjang Belanja Masih Kosong</h2>
            <p style="color:var(--slate); margin-bottom:24px;">Pilih biji kopi nusantara terbaik di katalog kami sekarang.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary"><i class="fas fa-coffee"></i> Belanja Kopi Sekarang</a>
        </div>
    @else
        <div class="cart-split-grid">
            <div>
                <!-- TABEL KERANJANG -->
                <form action="{{ route('cart.update') }}" method="POST" class="table-card">
                    @csrf
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th style="width:120px; text-align:center;">Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cart as $pId => $item)
                                <tr>
                                    <td>
                                        <div style="display:flex; align-items:center; gap:12px;">
                                            <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" style="width:50px; height:50px; border-radius:var(--radius-sm); object-fit:cover;" onerror="this.src='{{ asset('assets/images/products/kopikirlah-product-mockup.jpg') }}'">
                                            <div>
                                                <strong style="color:var(--primary); font-size:0.95rem;">{{ $item['name'] }}</strong>
                                                <div style="font-size:0.78rem; color:var(--slate);">Grade: {{ $item['grade'] }} &bull; {{ $item['weight'] }}g</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ \App\Services\CoffeeAgroService::formatRupiah($item['price']) }}</td>
                                    <td style="text-align:center;">
                                        <input type="number" name="qty[{{ $pId }}]" value="{{ $item['qty'] }}" min="1" max="99" class="form-control" style="width:70px; display:inline-block; text-align:center; padding:6px;">
                                    </td>
                                    <td><strong>{{ \App\Services\CoffeeAgroService::formatRupiah($item['price'] * $item['qty']) }}</strong></td>
                                    <td>
                                        <button type="button" onclick="document.getElementById('remove-form-{{ $pId }}').submit();" style="color:#C0392B; cursor:pointer; background:none; border:none; font-size:1rem;" title="Hapus Item">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:16px; flex-wrap:wrap; gap:10px;">
                        <a href="{{ route('catalog.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Tambah Kopi Lain</a>
                        <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-sync"></i> Perbarui Keranjang</button>
                    </div>
                </form>

                @foreach ($cart as $pId => $item)
                    <form id="remove-form-{{ $pId }}" action="{{ route('cart.remove') }}" method="POST" style="display:none;">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $pId }}">
                    </form>
                @endforeach

                <!-- FORM CHECKOUT DATA PENGIRIMAN & KUPON -->
                <div class="summary-card" style="margin-top:24px;">
                    <h3 style="color:var(--primary); font-size:1.15rem; margin-bottom:16px; border-bottom:1.5px solid var(--cream-light); padding-bottom:8px;">
                        <i class="fas fa-map-marker-alt"></i> Data Pengiriman &amp; Kupon
                    </h3>

                    <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                        @csrf
                        <div class="two-col-grid" style="gap:16px; margin-bottom:14px;">
                            <div>
                                <label style="display:block; font-size:0.85rem; font-weight:600; margin-bottom:4px;">Nama Lengkap *</label>
                                <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" class="form-control" required placeholder="Contoh: Budi Santoso">
                            </div>
                            <div>
                                <label style="display:block; font-size:0.85rem; font-weight:600; margin-bottom:4px;">Nomor Telepon/WA *</label>
                                <input type="tel" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" class="form-control" required placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        <div style="margin-bottom:14px;">
                            <label style="display:block; font-size:0.85rem; font-weight:600; margin-bottom:4px;">Alamat Lengkap Pengiriman *</label>
                            <textarea name="customer_address" rows="2" class="form-control" required placeholder="Jalan, No Rumah, RT/RW, Kecamatan, Kota">{{ old('customer_address', auth()->user()?->address) }}</textarea>
                        </div>

                        <div class="two-col-grid" style="gap:16px; margin-bottom:14px;">
                            <div>
                                <label style="display:block; font-size:0.85rem; font-weight:600; margin-bottom:4px;">Zona Pengiriman *</label>
                                <select name="shipping_zone" id="shipping_zone" class="form-control" onchange="document.getElementById('zone-input').value = this.value; document.getElementById('zone-form').submit();">
                                    @foreach (\App\Services\CoffeeAgroService::SHIPPING_RATES as $zone => $rate)
                                        <option value="{{ $zone }}" {{ $shippingZone === $zone ? 'selected' : '' }}>
                                            {{ $zone === 'Jawa' ? 'Pulau Jawa' : $zone }} ({{ \App\Services\CoffeeAgroService::formatRupiah($rate) }} / kg)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label style="display:block; font-size:0.85rem; font-weight:600; margin-bottom:4px;">Kode Kupon Promo</label>
                                <div style="display:flex; gap:6px;">
                                    <input type="text" id="coupon_input" name="coupon_code" value="{{ $couponCode }}" class="form-control" placeholder="KOPI10">
                                    <button type="button" onclick="document.getElementById('coupon-hidden').value = document.getElementById('coupon_input').value; document.getElementById('coupon-form').submit();" class="btn btn-secondary btn-sm" style="flex-shrink:0;">Pakai</button>
                                </div>
                                <div id="coupon-scala-feedback" style="display:none; font-size:0.78rem; font-weight:600; margin-top:6px;"></div>
                            </div>
                        </div>
                    </form>

                    <form id="zone-form" action="{{ route('cart.zone') }}" method="POST" style="display:none;">
                        @csrf
                        <input type="hidden" name="shipping_zone" id="zone-input">
                    </form>

                    <form id="coupon-form" action="{{ route('cart.coupon') }}" method="POST" style="display:none;">
                        @csrf
                        <input type="hidden" name="coupon_code" id="coupon-hidden">
                    </form>

                    @if ($availableCoupons->isNotEmpty())
                        <div style="margin-top:12px; font-size:0.8rem; color:var(--slate);">
                            <strong>Kupon Tersedia:</strong>
                            @foreach ($availableCoupons as $c)
                                <span style="display:inline-block; background:var(--cream-light); padding:2px 8px; border-radius:4px; margin:2px;">
                                    <code>{{ $c->code }}</code> ({{ $c->description }})
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- RINGKASAN PESANAN -->
            <div>
                <div class="summary-card" style="position:sticky; top:100px;">
                    <h3 style="color:var(--primary); font-size:1.2rem; margin-bottom:16px; border-bottom:2px solid var(--cream-light); padding-bottom:10px;">
                        Ringkasan Pesanan
                    </h3>

                    @php
                        $cartScalaPayload = [
                            'items' => collect($cart)->map(fn ($it, $pId) => [
                                'product_id' => (int) $pId,
                                'name' => $it['name'],
                                'price' => (int) $it['price'],
                                'qty' => (int) $it['qty'],
                                'weight' => (int) $it['weight'],
                            ])->values()->all(),
                            'coupons' => $availableCoupons->map(fn ($c) => [
                                'code' => $c->code,
                                'type' => $c->type,
                                'value' => (float) $c->value,
                                'min_purchase' => (int) $c->min_purchase,
                                'description' => $c->description,
                            ])->values()->all(),
                            'shipping_zone' => $shippingZone,
                            'shipping_rates' => \App\Services\CoffeeAgroService::SHIPPING_RATES,
                        ];
                    @endphp
                    <script id="cart-scala-data" type="application/json">@json($cartScalaPayload)</script>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="summary-subtotal">{{ \App\Services\CoffeeAgroService::formatRupiah($subtotal) }}</span>
                    </div>

                    <div class="summary-row" id="summary-discount-row" style="color:#27AE60; font-weight:600; display:{{ $discountAmount > 0 ? 'flex' : 'none' }};">
                        <span id="summary-discount-label">Diskon ({{ $couponCode }})</span>
                        <span id="summary-discount-val">- {{ \App\Services\CoffeeAgroService::formatRupiah($discountAmount) }}</span>
                    </div>

                    <div class="summary-row">
                        <span id="summary-shipping-label">Ongkir ({{ $totalWeightGram / 1000 }} kg - {{ $shippingZone }})</span>
                        <span id="summary-shipping-val">{{ \App\Services\CoffeeAgroService::formatRupiah($shippingCost) }}</span>
                    </div>

                    <div class="summary-row">
                        <span>Pajak PPN 11%</span>
                        <span id="summary-tax-val">{{ \App\Services\CoffeeAgroService::formatRupiah($taxAmount) }}</span>
                    </div>

                    <div class="summary-row total">
                        <span>TOTAL</span>
                        <span id="summary-grand-total">{{ \App\Services\CoffeeAgroService::formatRupiah($grandTotal) }}</span>
                    </div>

                    <div style="margin: 20px 0 16px; padding: 12px; background:var(--cream-light); border-radius:var(--radius-sm); font-size:0.86rem; color:var(--medium-brown);">
                        <i class="fas fa-check-circle" style="color:#27AE60;"></i> Validasi stok database: <strong>Aktif</strong><br>
                        <i class="fas fa-boxes-stacked" style="color:var(--primary);"></i> Alokasi batch: <strong>FIFO Terjamin</strong>
                    </div>

                    <button type="submit" form="checkout-form" class="btn btn-primary btn-block" style="padding:14px; font-size:1rem;">
                        <i class="fas fa-credit-card"></i> Buat Pesanan (Bayar QRIS)
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
