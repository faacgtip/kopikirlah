<?php

namespace App\Http\Controllers;

use App\Models\CoffeeRegion;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $originFilter = trim((string) $request->query('origin', ''));
        $regionFilter = $request->query('region_id', '');
        $gradeFilter = trim((string) $request->query('grade', ''));
        $roastFilter = trim((string) $request->query('roast', ''));
        $search = trim((string) $request->query('q', ''));
        $sort = trim((string) $request->query('sort', 'cupping_desc'));

        $query = Product::query()
            ->with(['batch', 'coffeeRegion', 'geographicalIndication'])
            ->leftJoin('batches', 'products.batch_id', '=', 'batches.id')
            ->select('products.*');

        if ($originFilter !== '') {
            $query->where('products.origin', 'like', "%{$originFilter}%");
        }
        if ($regionFilter !== '' && is_numeric($regionFilter)) {
            $query->where('products.coffee_region_id', (int) $regionFilter);
        }
        if ($gradeFilter !== '') {
            $query->where('products.grade', $gradeFilter);
        }
        if ($roastFilter !== '') {
            $query->where('products.roast_level', $roastFilter);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('products.name', 'like', "%{$search}%")
                    ->orWhere('products.origin', 'like', "%{$search}%")
                    ->orWhere('products.description', 'like', "%{$search}%");
            });
        }

        match ($sort) {
            'price_asc' => $query->orderBy('products.price', 'asc'),
            'price_desc' => $query->orderBy('products.price', 'desc'),
            'name_asc' => $query->orderBy('products.name', 'asc'),
            default => $query->orderByDesc('batches.cupping_score'),
        };

        $products = $query->get();

        $origins = Product::query()
            ->select('origin')
            ->distinct()
            ->orderBy('origin')
            ->pluck('origin');

        $regions = CoffeeRegion::orderBy('region_number')->get();

        return view('catalog.index', compact(
            'products',
            'origins',
            'regions',
            'originFilter',
            'regionFilter',
            'gradeFilter',
            'roastFilter',
            'search',
            'sort'
        ));
    }

    public function show(Product $product): View
    {
        $product->load([
            'batch',
            'coffeeRegion.geographicalIndications',
            'geographicalIndication',
        ]);

        $relatedProducts = Product::with('batch')
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product): void {
                $q->where('grade', $product->grade);
                if ($product->coffee_region_id) {
                    $q->orWhere('coffee_region_id', $product->coffee_region_id);
                }
            })
            ->limit(3)
            ->get();

        return view('catalog.show', compact('product', 'relatedProducts'));
    }
}
