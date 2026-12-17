<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\CoffeeGeographicalIndication;
use App\Models\CoffeeRegion;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalBatches = Batch::count();
        $totalStockKg = (float) Batch::sum('remaining_kg');
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '<=', 15)->orderBy('stock')->get();
        $totalOrders = Order::where('status', '!=', 'Dibatalkan')->count();
        $totalRevenue = (float) Order::where('status', '!=', 'Dibatalkan')->sum('total');
        $recentOrders = Order::with('items')->orderByDesc('created_at')->limit(5)->get();

        // Statistik dataset kopi Indonesia dari database
        $totalRegions = CoffeeRegion::count();
        $totalGIs = CoffeeGeographicalIndication::count();
        $productsWithRegion = Product::whereNotNull('coffee_region_id')->count();
        $productsWithGI = Product::whereNotNull('coffee_geographical_indication_id')->count();

        $regionsByProvince = CoffeeRegion::select('province', DB::raw('COUNT(*) as total'))
            ->groupBy('province')
            ->orderByDesc('total')
            ->get();

        $giBySpecies = CoffeeGeographicalIndication::select('species', DB::raw('COUNT(*) as total'))
            ->groupBy('species')
            ->orderByDesc('total')
            ->get();

        $giByYear = CoffeeGeographicalIndication::select('registration_year', DB::raw('COUNT(*) as total'))
            ->groupBy('registration_year')
            ->orderBy('registration_year')
            ->get();

        return view('admin.dashboard', compact(
            'totalBatches',
            'totalStockKg',
            'totalProducts',
            'lowStockProducts',
            'totalOrders',
            'totalRevenue',
            'recentOrders',
            'totalRegions',
            'totalGIs',
            'productsWithRegion',
            'productsWithGI',
            'regionsByProvince',
            'giBySpecies',
            'giByYear'
        ));
    }
}
