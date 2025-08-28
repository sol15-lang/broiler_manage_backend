<?php

namespace App\Http\Controllers;

use App\Models\Broiler;
use App\Models\Categories;
use App\Models\DailyReport;
use App\Models\Inventories;
use Illuminate\Http\Request;

class DailyReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $dailyreport = DailyReport::all();
            return response()->json($dailyreport);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch broilers.",
                $error
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'broiler_id'       => 'required|exists:broilers,id',
            'date'             => 'required|date',
            'mean_weight'      => 'nullable|numeric|min:0',
            'mortality'        => 'nullable|integer|min:0',
            'feed_used_id'     => 'nullable|exists:categories,id',
            'feed_quantity'    => 'nullable|integer|min:0',
            'medicine_used_id' => 'nullable|exists:categories,id',
            'medicine_quantity' => 'nullable|integer|min:0',
        ]);

        try {
            $report = new DailyReport();
            $report->broiler_id       = $request->broiler_id;
            $report->date             = $request->date;
            $report->mean_weight      = $request->mean_weight;

            $dailyreport = Broiler::findOrFail($request->broiler_id);

            // Handle mortality
            if ($request->filled('mortality')) {
                $report->mortality = $request->mortality;

                // Subtract mortality from dailyreport quantity
                $dailyreport->quantity -= $request->mortality;
                if ($dailyreport->quantity < 0) {
                    $dailyreport->quantity = 0;
                }
                $dailyreport->save();
            }

            // Handle feed usage
            if ($request->filled('feed_used_id') && $request->filled('feed_quantity')) {
                $report->feed_used_id    = $request->feed_used_id;
                $report->feed_quantity   = $request->feed_quantity;

                $this->subtractInventory($request->broiler_id, $request->feed_used_id, $request->feed_quantity);
            }

            // Handle medicine usage
            if ($request->filled('medicine_used_id') && $request->filled('medicine_quantity')) {
                $report->medicine_used_id    = $request->medicine_used_id;
                $report->medicine_quantity   = $request->medicine_quantity;

                $this->subtractInventory($request->broiler_id, $request->medicine_used_id, $request->medicine_quantity);
            }

            $report->save();

            return response()->json([
                'message' => 'Daily report created successfully.',
                'daily_report' => $report,
                'updated_broiler_quantity' => $dailyreport->quantity,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to create daily report.',
                'message' => $e->getMessage()
            ], 500);
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(DailyReport $dailyReport, $id)
    {
        try {
            $dailyreport = DailyReport::findOrFail($id);
            return response()->json($dailyreport);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch dailyreport.",
                $error
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DailyReport $dailyReport)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    private function subtractInventory($broiler_id, $category_id, $quantityUsed)
    {
        $inventory = Inventories::where('broiler_id', $broiler_id)
            ->where('category_id', $category_id)
            ->first();

        if ($inventory) {
            $inventory->quantity -= $quantityUsed;
            if ($inventory->quantity < 0) {
                $inventory->quantity = 0;
            }
            $inventory->save();
        }
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'broiler_id'        => 'required|exists:broilers,id',
            'date'              => 'required|date',
            'mean_weight'       => 'nullable|numeric|min:0',
            'mortality'         => 'nullable|integer|min:0',
            'feed_used_id'      => 'nullable|exists:categories,id',
            'feed_quantity'     => 'nullable|integer|min:0',
            'medicine_used_id'  => 'nullable|exists:categories,id',
            'medicine_quantity' => 'nullable|integer|min:0',
        ]);

        try {
            $report = DailyReport::findOrFail($id);
            $broiler = Broiler::findOrFail($request->broiler_id);

            // Revert previous mortality
            if (!is_null($report->mortality)) {
                $broiler->quantity += $report->mortality;
            }

            // Update fields
            $report->broiler_id   = $request->broiler_id;
            $report->date         = $request->date;
            $report->mean_weight  = $request->mean_weight;

            // Apply new mortality
            if ($request->filled('mortality')) {
                $report->mortality = $request->mortality;
                $broiler->quantity -= $request->mortality;
                if ($broiler->quantity < 0) {
                    $broiler->quantity = 0;
                }
            } else {
                $report->mortality = null;
            }

            // Handle feed usage
            if ($request->filled('feed_used_id') && $request->filled('feed_quantity')) {
                $report->feed_used_id    = $request->feed_used_id;
                $report->feed_quantity   = $request->feed_quantity;

                $this->subtractInventory($request->broiler_id, $request->feed_used_id, $request->feed_quantity);
            } else {
                $report->feed_used_id = null;
                $report->feed_quantity = null;
            }

            // Handle medicine usage
            if ($request->filled('medicine_used_id') && $request->filled('medicine_quantity')) {
                $report->medicine_used_id    = $request->medicine_used_id;
                $report->medicine_quantity   = $request->medicine_quantity;

                $this->subtractInventory($request->broiler_id, $request->medicine_used_id, $request->medicine_quantity);
            } else {
                $report->medicine_used_id = null;
                $report->medicine_quantity = null;
            }

            $broiler->save();
            $report->save();

            return response()->json([
                'message' => 'Daily report updated successfully.',
                'daily_report' => $report,
                'updated_broiler_quantity' => $broiler->quantity,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update daily report.',
                'message' => $e->getMessage()
            ], 500);
        }
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DailyReport $dailyReport, $id)
    {
        try {
            $dailyreport = DailyReport::findOrFail($id);
            $dailyreport->delete();
            return response()->json("Broiler deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete dailyreport.",
                $error
            ], 500);
        }
    }
}
