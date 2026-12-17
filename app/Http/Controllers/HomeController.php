<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\CoffeeGeographicalIndication;
use App\Models\CoffeeRegion;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::query()
            ->with(['batch', 'coffeeRegion', 'geographicalIndication'])
            ->leftJoin('batches', 'products.batch_id', '=', 'batches.id')
            ->select('products.*')
            ->orderByDesc('batches.cupping_score')
            ->limit(6)
            ->get();

        $totalBatch = Batch::count();
        $totalStokKg = (float) Batch::sum('remaining_kg');
        $totalRegions = CoffeeRegion::count();
        $totalGIs = CoffeeGeographicalIndication::count();
        $allRegions = CoffeeRegion::orderBy('region_number')->get();

        return view('home', compact(
            'featuredProducts',
            'totalBatch',
            'totalStokKg',
            'totalRegions',
            'totalGIs',
            'allRegions'
        ));
    }

    public function about(): View
    {
        $metadata = [];
        $metaPath = database_path('data/dataset_metadata.json');
        if (file_exists($metaPath)) {
            $metadata = json_decode(file_get_contents($metaPath), true) ?? [];
        }

        $totalRegions = CoffeeRegion::count();
        $totalGIs = CoffeeGeographicalIndication::count();

        return view('about', compact('metadata', 'totalRegions', 'totalGIs'));
    }
}
