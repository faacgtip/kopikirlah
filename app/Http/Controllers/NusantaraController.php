<?php

namespace App\Http\Controllers;

use App\Models\CoffeeGeographicalIndication;
use App\Models\CoffeeRegion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NusantaraController extends Controller
{
    public function regions(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $province = trim((string) $request->query('province', ''));
        $coffeeType = trim((string) $request->query('coffee_type', ''));
        $kawasan = trim((string) $request->query('kawasan', ''));

        $query = CoffeeRegion::withCount(['geographicalIndications', 'products'])
            ->orderBy('region_number');

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('harvest_area', 'like', "%{$search}%")
                    ->orWhere('province', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%");
            });
        }
        if ($province !== '') {
            $query->where('province', $province);
        }
        if ($coffeeType !== '') {
            $query->where('coffee_type', 'like', "%{$coffeeType}%");
        }
        if ($kawasan !== '') {
            $query->where('kawasan', $kawasan);
        }

        $regions = $query->get();

        $provinces = CoffeeRegion::select('province')->distinct()->orderBy('province')->pluck('province');
        $kawasans = CoffeeRegion::select('kawasan')->distinct()->orderBy('kawasan')->pluck('kawasan');
        $coffeeTypes = ['Arabika', 'Robusta', 'Liberika'];

        return view('nusantara.regions', compact(
            'regions',
            'provinces',
            'kawasans',
            'coffeeTypes',
            'search',
            'province',
            'coffeeType',
            'kawasan'
        ));
    }

    public function regionShow(CoffeeRegion $region): View
    {
        $region->load([
            'geographicalIndications',
            'products.batch',
            'batches',
        ]);

        return view('nusantara.region-show', compact('region'));
    }

    public function geographicalIndications(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $province = trim((string) $request->query('province', ''));
        $species = trim((string) $request->query('species', ''));
        $year = trim((string) $request->query('year', ''));
        $status = trim((string) $request->query('atlas_status', ''));

        $query = CoffeeGeographicalIndication::with(['coffeeRegion', 'products'])
            ->orderBy('registration_year')
            ->orderBy('idg_number');

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('idg_number', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%")
                    ->orWhere('province', 'like', "%{$search}%");
            });
        }
        if ($province !== '') {
            $query->where('province', $province);
        }
        if ($species !== '') {
            $query->where('species', $species);
        }
        if ($year !== '' && is_numeric($year)) {
            $query->where('registration_year', (int) $year);
        }
        if ($status !== '') {
            $query->where('atlas_status', $status);
        }

        $indications = $query->get();

        $provinces = CoffeeGeographicalIndication::select('province')->distinct()->orderBy('province')->pluck('province');
        $speciesList = CoffeeGeographicalIndication::select('species')->distinct()->orderBy('species')->pluck('species');
        $years = CoffeeGeographicalIndication::select('registration_year')->distinct()->orderBy('registration_year')->pluck('registration_year');
        $statuses = CoffeeGeographicalIndication::select('atlas_status')->distinct()->orderBy('atlas_status')->pluck('atlas_status');

        return view('nusantara.gi-directory', compact(
            'indications',
            'provinces',
            'speciesList',
            'years',
            'statuses',
            'search',
            'province',
            'species',
            'year',
            'status'
        ));
    }

    public function statistics(): View
    {
        $totalRegions = CoffeeRegion::count();
        $totalGIs = CoffeeGeographicalIndication::count();
        $totalProvincesCovered = CoffeeRegion::select('province')
            ->union(CoffeeGeographicalIndication::select('province'))
            ->distinct()
            ->count();

        // 1. Daerah kopi per provinsi
        $regionsByProvince = CoffeeRegion::select('province', DB::raw('COUNT(*) as total'))
            ->groupBy('province')
            ->orderByDesc('total')
            ->orderBy('province')
            ->get();

        // 2. Daerah kopi berdasarkan jenis kopi (verbatim dari sheet 1)
        $regionsByType = CoffeeRegion::select('coffee_type', DB::raw('COUNT(*) as total'))
            ->groupBy('coffee_type')
            ->orderByDesc('total')
            ->get();

        // 3. Produk IG berdasarkan spesies
        $giBySpecies = CoffeeGeographicalIndication::select('species', DB::raw('COUNT(*) as total'))
            ->groupBy('species')
            ->orderByDesc('total')
            ->get();

        // 4. Persebaran produk IG berdasarkan provinsi
        $giByProvince = CoffeeGeographicalIndication::select('province', DB::raw('COUNT(*) as total'))
            ->groupBy('province')
            ->orderByDesc('total')
            ->orderBy('province')
            ->get();

        // 5. Statistik tahun pendaftaran IG
        $giByYear = CoffeeGeographicalIndication::select('registration_year', DB::raw('COUNT(*) as total'))
            ->groupBy('registration_year')
            ->orderBy('registration_year')
            ->get();

        // 6. Sebaran kawasan (untuk peta/klaster Nusantara berbasis data riil DB)
        $regionsByKawasan = CoffeeRegion::withCount('geographicalIndications')
            ->orderBy('region_number')
            ->get()
            ->groupBy('kawasan');

        $provinceMatrix = [];
        foreach ($regionsByProvince as $row) {
            $provinceMatrix[$row->province] = [
                'province' => $row->province,
                'regions_count' => (int) $row->total,
                'gi_count' => 0,
            ];
        }
        foreach ($giByProvince as $row) {
            if (! isset($provinceMatrix[$row->province])) {
                $provinceMatrix[$row->province] = [
                    'province' => $row->province,
                    'regions_count' => 0,
                    'gi_count' => (int) $row->total,
                ];
            } else {
                $provinceMatrix[$row->province]['gi_count'] = (int) $row->total;
            }
        }
        uasort($provinceMatrix, fn ($a, $b) => ($b['regions_count'] + $b['gi_count']) <=> ($a['regions_count'] + $a['gi_count']));

        return view('nusantara.statistics', compact(
            'totalRegions',
            'totalGIs',
            'totalProvincesCovered',
            'regionsByProvince',
            'regionsByType',
            'giBySpecies',
            'giByProvince',
            'giByYear',
            'regionsByKawasan',
            'provinceMatrix'
        ));
    }
}
