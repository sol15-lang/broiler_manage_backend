<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use App\Models\Broiler;
use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function calculateTotals()
    {
        $grouped = Sales::all()
            ->groupBy('broiler_id')
            ->map(function ($group) {
                return $group->sum('total_amount');
            });

        foreach ($grouped as $broilerId => $total) {
            Broiler::where('id', $broilerId)->update([
                'total_sales' => $total,
            ]);
        }

        return response()->json(['message' => 'Total sales updated successfully.']);
    }
}
