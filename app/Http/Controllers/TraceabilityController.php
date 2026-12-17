<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\OrderAllocation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TraceabilityController extends Controller
{
    public function index(Request $request): View
    {
        $searchCode = trim((string) $request->query('code', 'B-2026-001'));

        $batch = null;
        $allocations = collect();

        if ($searchCode !== '') {
            $batch = Batch::with('coffeeRegion')
                ->where('code', $searchCode)
                ->first();

            if ($batch) {
                $allocations = OrderAllocation::with('order')
                    ->where('batch_code', $batch->code)
                    ->whereHas('order')
                    ->get()
                    ->sortByDesc(fn ($alloc) => $alloc->order?->created_at);
            }
        }

        $allBatches = Batch::select('code', 'origin', 'grade')
            ->orderByDesc('harvest_date')
            ->get();

        return view('traceability.index', compact('searchCode', 'batch', 'allocations', 'allBatches'));
    }
}
