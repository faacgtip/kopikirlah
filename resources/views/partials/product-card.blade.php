<div class="product-card">
    <a href="{{ route('catalog.show', $product) }}" class="card-img-wrap" style="display:block;">
        <span class="badge-grade grade-{{ $product->grade }}">{{ $product->grade }}</span>
        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="card-img" onerror="this.src='{{ asset('assets/images/products/kopikirlah-product-mockup.jpg') }}'">
    </a>
    <div class="card-body">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:6px; flex-wrap:wrap; margin-bottom:4px;">
            <span class="card-origin"><i class="fas fa-map-marker-alt"></i> {{ $product->origin }}</span>
            @if ($product->geographicalIndication)
                <span class="badge-ig" title="{{ $product->geographicalIndication->idg_number }}">
                    <i class="fas fa-certificate"></i> IG
                </span>
            @endif
        </div>

        <h3 class="card-title">
            <a href="{{ route('catalog.show', $product) }}">{{ $product->name }}</a>
        </h3>

        <div class="card-meta">
            <span>Roast: <strong>{{ $product->roast_level }}</strong></span> &bull;
            <span>Cupping: <strong>{{ $product->batch?->cupping_score ?? '80+' }}</strong> pts</span>
            @if ($product->coffeeRegion)
                <div style="font-size:0.76rem; color:var(--slate); margin-top:2px;">
                    {{ $product->coffeeRegion->coffee_type }} &bull; {{ $product->coffeeRegion->province }}
                </div>
            @endif
        </div>

        <p style="font-size:0.83rem; color:var(--medium-brown); margin-bottom:14px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
            {{ $product->description }}
        </p>

        <div class="card-price-row">
            <div>
                <span class="price-val">{{ \App\Services\CoffeeAgroService::formatRupiah($product->price) }}</span>
                <div class="stock-badge">
                    @if ($product->stock > 0)
                        Stok: {{ $product->stock }} pcs ({{ $product->size_gram }}g)
                    @else
                        <span style="color:#C0392B;">Stok Habis</span>
                    @endif
                </div>
            </div>
            <div style="display:flex; gap:6px; align-items:center;">
                <a href="{{ route('catalog.show', $product) }}" class="btn btn-outline btn-sm" title="Detail Produk">
                    <i class="fas fa-eye"></i>
                </a>
                <form action="{{ route('cart.add') }}" method="POST" style="margin:0;">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="qty" value="1">
                    <button type="submit" class="btn btn-primary btn-sm" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                        <i class="fas fa-plus"></i> {{ $product->stock <= 0 ? 'Habis' : 'Keranjang' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
