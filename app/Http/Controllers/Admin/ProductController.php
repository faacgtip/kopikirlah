<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductStockRequest;
use App\Models\Batch;
use App\Models\CoffeeGeographicalIndication;
use App\Models\CoffeeRegion;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['batch', 'coffeeRegion', 'geographicalIndication'])
            ->orderByDesc('id')
            ->get();

        $batches = Batch::orderByDesc('harvest_date')->get();
        $regions = CoffeeRegion::with('geographicalIndications')->orderBy('region_number')->get();
        $geographicalIndications = CoffeeGeographicalIndication::orderBy('product_name')->get();

        return view('admin.products.index', compact(
            'products',
            'batches',
            'regions',
            'geographicalIndications'
        ));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $batch = ! empty($data['batch_id']) ? Batch::find($data['batch_id']) : null;
        $region = ! empty($data['coffee_region_id']) ? CoffeeRegion::find($data['coffee_region_id']) : null;

        // Tentukan asal daerah secara konsisten: dari daerah kopi dataset, fallback ke batch atau input manual
        $origin = trim((string) ($data['origin'] ?? ''));
        if ($region) {
            $origin = $region->name . ', ' . $region->province;
        } elseif ($origin === '' && $batch) {
            $origin = $batch->origin;
        } elseif ($origin === '') {
            $origin = 'Indonesia';
        }

        $grade = $batch?->grade ?? 'Premium';

        $code = 'PRD-' . sprintf('%03d', random_int(10, 999));
        while (Product::where('code', $code)->exists()) {
            $code = 'PRD-' . sprintf('%03d', random_int(10, 999));
        }

        $product = Product::create([
            'code' => $code,
            'name' => $data['name'],
            'origin' => $origin,
            'coffee_region_id' => $region?->id,
            'coffee_geographical_indication_id' => $data['coffee_geographical_indication_id'] ?? null,
            'grade' => $grade,
            'roast_level' => $data['roast_level'],
            'size_gram' => $data['size_gram'],
            'price' => $data['price'],
            'description' => $data['description'] ?? null,
            'image' => $data['image'],
            'batch_id' => $batch?->id,
            'stock' => $data['stock'],
            'category' => $data['category'] ?: 'Single Origin',
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', "Produk {$product->name} berhasil ditambahkan ke katalog toko!");
    }

    public function update(UpdateProductStockRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()->route('admin.products.index')
            ->with('success', "Stok dan harga {$product->name} berhasil diperbarui!");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('warning', "Produk {$name} telah dihapus dari katalog.");
    }
}
