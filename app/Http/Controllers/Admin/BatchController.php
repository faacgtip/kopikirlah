<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBatchRequest;
use App\Models\Batch;
use App\Models\CoffeeRegion;
use App\Services\CoffeeAgroService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BatchController extends Controller
{
    public function index(): View
    {
        $batches = Batch::with('coffeeRegion')
            ->orderByDesc('harvest_date')
            ->orderByDesc('id')
            ->get();

        $regions = CoffeeRegion::orderBy('region_number')->get();

        return view('admin.batches.index', compact('batches', 'regions'));
    }

    public function store(StoreBatchRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $scores = [
            (float) $data['cupping_aroma'],
            (float) $data['cupping_flavor'],
            (float) $data['cupping_aftertaste'],
            (float) $data['cupping_acidity'],
            (float) $data['cupping_body'],
            (float) $data['cupping_balance'],
        ];

        $totalCuppingScore = CoffeeAgroService::cuppingScore($scores);
        $grade = CoffeeAgroService::gradeFromScore($totalCuppingScore);
        $roastedKg = CoffeeAgroService::roastedWeight((float) $data['green_kg'], (float) $data['roast_loss_pct']);

        $batchCode = 'B-' . date('Y') . '-' . sprintf('%03d', random_int(10, 999));
        while (Batch::where('code', $batchCode)->exists()) {
            $batchCode = 'B-' . date('Y') . '-' . sprintf('%03d', random_int(10, 999));
        }

        Batch::create([
            'code' => $batchCode,
            'origin' => $data['origin'],
            'coffee_region_id' => $data['coffee_region_id'] ?? null,
            'green_kg' => $data['green_kg'],
            'harvest_date' => $data['harvest_date'],
            'buy_price_per_kg' => $data['buy_price_per_kg'],
            'cupping_aroma' => $data['cupping_aroma'],
            'cupping_flavor' => $data['cupping_flavor'],
            'cupping_aftertaste' => $data['cupping_aftertaste'],
            'cupping_acidity' => $data['cupping_acidity'],
            'cupping_body' => $data['cupping_body'],
            'cupping_balance' => $data['cupping_balance'],
            'cupping_score' => $totalCuppingScore,
            'grade' => $grade,
            'roast_level' => $data['roast_level'],
            'roast_loss_pct' => $data['roast_loss_pct'],
            'roasted_kg' => $roastedKg,
            'remaining_kg' => $roastedKg,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('admin.batches.index')
            ->with('success', "Batch {$batchCode} berhasil disimpan! Grade otomatis: {$grade} (Skor: {$totalCuppingScore}).");
    }
}
