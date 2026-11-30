<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProfitReportService;
use App\Support\ReportPeriod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfitReportController extends Controller
{
    public function index(Request $request, ProfitReportService $service)
    {
        $validated = $request->validate([
            'period' => ['nullable', Rule::in(array_keys(ReportPeriod::PERIODS))],
            'start' => ['nullable', 'date_format:Y-m-d'],
            'end' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start'],
        ]);

        $period = $validated['period'] ?? 'month';

        [$from, $to, $periodLabel] = ReportPeriod::resolve(
            $period,
            $validated['start'] ?? null,
            $validated['end'] ?? null,
        );

        return view('admin.profit.index', [
            'report' => $service->report($from, $to),
            'costIssues' => $service->productsWithCostIssues(),
            'excludedCategories' => ProfitReportService::EXCLUDED_EXPENSE_CATEGORIES,
            'periods' => ReportPeriod::PERIODS,
            'period' => $period,
            'periodLabel' => $periodLabel,
            'start' => $validated['start'] ?? $from?->toDateString(),
            'end' => $validated['end'] ?? $to?->toDateString(),
        ]);
    }
}
