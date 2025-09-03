<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use App\Models\Localsale;
use App\Models\Broiler;
use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function calculateTotals()
    {
        // Group totals from Sales (QMP/processor)
        $salesGrouped = Sales::all()
            ->groupBy('broiler_id')
            ->map(function ($group) {
                return $group->sum('total_amount');
            });

        // Group totals from Localsale
        $localsGrouped = Localsale::all()
            ->groupBy('broiler_id')
            ->map(function ($group) {
                return $group->sum('total_amount');
            });

        // Merge both results → sum per broiler
        $allBroilers = $salesGrouped->keys()->merge($localsGrouped->keys())->unique();

        foreach ($allBroilers as $broilerId) {
            $totalSales = ($salesGrouped[$broilerId] ?? 0) + ($localsGrouped[$broilerId] ?? 0);

            Broiler::where('id', $broilerId)->update([
                'total_sales' => $totalSales,
            ]);
        }

        return response()->json(['message' => 'Total sales (locals + QMP) updated successfully.']);
    }
}
