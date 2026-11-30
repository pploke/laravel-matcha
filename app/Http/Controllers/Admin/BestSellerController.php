<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BestSellerService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BestSellerController extends Controller
{
    public function index(Request $request, BestSellerService $service)
    {
        $validated = $request->validate([
            'period' => ['nullable', Rule::in(array_keys(BestSellerService::PERIODS))],
            'start' => ['nullable', 'date_format:Y-m-d'],
            'end' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start'],
        ]);

        $period = $validated['period'] ?? 'month';

        [$from, $to, $periodLabel] = $service->resolvePeriod(
            $period,
            $validated['start'] ?? null,
            $validated['end'] ?? null,
        );

        $products = $service->query($from, $to)
            ->paginate(10)
            ->withQueryString();

        $summary = $service->summary($from, $to);

        return view('admin.best-sellers.index', [
            'products' => $products,
            'summary' => $summary,
            'periods' => BestSellerService::PERIODS,
            'period' => $period,
            'periodLabel' => $periodLabel,
            'start' => $validated['start'] ?? $from?->toDateString(),
            'end' => $validated['end'] ?? $to?->toDateString(),
        ]);
    }
}
