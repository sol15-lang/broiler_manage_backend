<?php

namespace App\Http\Controllers;

use App\Models\Broiler;
use App\Http\Controllers\Controller;
use App\Models\Farms;
use Illuminate\Http\Request;

class BroilerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $broiler = Broiler::all();
            return response()->json($broiler);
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
            'farm_name' => 'required|string|exists:farms,name',
            'batch_name' => 'required|string',
            'quantity' => 'required|integer',
            'arrival_date' => 'required|date',
            'age_in_days' => 'required|date',
            'status' => 'required|in:active,sold'
        ]);
        $farms = Farms::where('name', $request->farm_name)->first();
        try {
            $broiler = new Broiler();
            $broiler->farm_id = $farms->id;
            $broiler->batch_name = $request->batch_name;
            $broiler->quantity = $request->quantity;
            $broiler->arrival_date = $request->arrival_date;
            $broiler->age_in_days = $request->age_in_days;
            $broiler->status = $request->status;
            $broiler->save();
            return response()->json($broiler);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create a broiler.",
                $error
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Broiler $broiler, $id)
    {
        try {
            $broiler = Broiler::findOrFail($id);
            return response()->json($broiler);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch broiler.",
                $error
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Broiler $broiler)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Broiler $broiler, $id)
    {
        $request->validate([
            'farm_name' => 'required|string|exists:farms,name',
            'batch_name' => 'required|string',
            'quantity' => 'required|integer',
            'arrival_date' => 'required|date',
            'age_in_days' => 'required|date',
            'status' => 'required|in:active,sold'
        ]);
        $farm = Farms::where('name', $request->farm_name)->first();
        try {
            $broiler = Broiler::findOrFail($id);
            $broiler->farm_id = $farm->id;
            $broiler->batch_name = $request->batch_name;
            $broiler->quantity = $request->quantity;
            $broiler->arrival_date = $request->arrival_date;
            $broiler->age_in_days = $request->age_in_days;
            $broiler->status = $request->status;
            $broiler->update();
            return response()->json($broiler);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to update broiler.",
                $error
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Broiler $broiler, $id)
    {
        try {
            $broiler = Broiler::findOrFail($id);
            $broiler->delete();
            return response()->json("Broiler deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete broiler.",
                $error
            ], 500);
        }
    }
}
