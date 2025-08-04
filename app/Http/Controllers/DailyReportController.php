<?php

namespace App\Http\Controllers;

use App\Models\daily_report;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DailyReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $daily_report = daily_report::all();
            return response()->json($daily_report);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch report.",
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
            'broiler_id' => 'required|exists:broilers,id',
            'report_date' => [
                'required',
                'date',
                Rule::unique('daily_reports')->where(function ($query) use ($request) {
                    return $query->where('broiler_id', $request->broiler_id);
                }),
            ],
        ]);
        $request->validate([
            'feed_inventory_id' => 'required|string',
            'feed_used' => 'required|integer',
            'medicine_inventory_id' => 'nullable|string',
            'medicine_name' => 'nullable|string',
            'medicine_used' => 'nullable|integer',
            'mean_weight' => 'required|numeric|min:0',
            'mortality' => 'nullable|integer|min:0',
        ]);

        try {
            $daily_report = new daily_report();
            $daily_report->broiler_id = $request->broiler_id;
            $daily_report->report_date = $request->report_date;
            $daily_report->feed_inventory_id = $request->feed_inventory_id;
            $daily_report->feed_used = $request->feed_used;
            $daily_report->medicine_name = $request->medicine_name;
            $daily_report->medicine_used = $request->medicine_used;
            $daily_report->mean_weight = $request->mean_weight ?? 0;
            $daily_report->mortality = $request->mortality;
            $daily_report->save();
            return response()->json($daily_report);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create a report.",
                $error
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(daily_report $daily_report, $id)
    {
        try {
            $daily_report = daily_report::findOrFail($id);
            return response()->json($daily_report);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch report.",
                $error
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(daily_report $daily_report)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, daily_report $daily_report, $id)
    {
        $request->validate([
            'feed_inventory_id' => 'required|string',
            'feed_used' => 'required|integer',
            'medicine_inventory_id' => 'nullable|string',
            'medicine_name' => 'nullable|string',
            'medicine_used' => 'nullable|integer',
            'mean_weight' => 'required|numeric|min:0',
            'mortality' => 'nullable|integer|min:0',
        ]);

        try {
            $daily_report = daily_report::findOrFail($id);
            $daily_report->broiler_id = $request->broiler_id;
            $daily_report->report_date = $request->report_date;
            $daily_report->feed_inventory_id = $request->feed_inventory_id;
            $daily_report->feed_used = $request->feed_used;
            $daily_report->medicine_name = $request->medicine_name;
            $daily_report->medicine_used = $request->medicine_used;
            $daily_report->mean_weight = $request->mean_weight ?? 0;
            $daily_report->mortality = $request->mortality;
            $daily_report->update();
            return response()->json($daily_report);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to update report.",
                $error
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(daily_report $daily_report, $id)
    {
        try {
            $daily_report = daily_report::findOrFail($id);
            $daily_report->delete();
            return response()->json("daily_report deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete report.",
                $error
            ], 500);
        }
    }
}
