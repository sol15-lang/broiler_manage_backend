<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        try {
            $sales = Sales::all();
            return response()->json($sales);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch items.",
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
            'date_of_sale' => 'required|date',
            'number_of_birds_sold' => 'required|integer|min:0',
            'number_of_birds_per_crate' => 'required|integer|min:0',
            'total_weight' => 'required|numeric|min:0',
            'mortality' => 'required|integer|min:0',
            'weight_of_mortality' => 'required|numeric|min:0',
            'weight_of_crate' => 'required|numeric|min:0',
            'cost_per_bird' => 'required|numeric|min:0',
        ]);

        try {
            $sales = new Sales();

            $sales->broiler_id = $request->broiler_id;
            $sales->date_of_sale = $request->date_of_sale;
            $sales->number_of_birds_sold = $request->number_of_birds_sold;
            $sales->number_of_birds_per_crate = $request->number_of_birds_per_crate;
            $sales->total_weight = $request->total_weight;
            $sales->mortality = $request->mortality;
            $sales->weight_of_mortality = $request->weight_of_mortality;

            $sales->number_of_crates = $sales->number_of_birds_per_crate > 0
                ? ceil($sales->number_of_birds_sold / $sales->number_of_birds_per_crate)
                : 0;

            $sales->weight_of_crate = $request->weight_of_crate;
            $sales->weight_of_crates = $sales->number_of_crates * $sales->weight_of_crate;

            $sales->final_weight = max(0, $sales->total_weight - $sales->weight_of_mortality - $sales->weight_of_crates);
            $sales->final_number_of_birds = max(0, $sales->number_of_birds_sold - $sales->mortality);

            $sales->mean_weight = $sales->final_number_of_birds > 0
                ? round($sales->final_weight / $sales->final_number_of_birds, 2)
                : 0;

            $sales->cost_per_bird = $request->cost_per_bird;
            $sales->total_amount = $sales->final_number_of_birds * $sales->mean_weight * $sales->cost_per_bird;

            $sales->save();

            return response()->json($sales, 201);
        } catch (\Exception $error) {
            return response()->json([
                "error" => "Failed to create a sales record.",
                "details" => $error->getMessage()
            ], 500);
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Sales $sales, $id)
    {
        try {
            $sales = Sales::findOrFail($id);
            return response()->json($sales);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch item.",
                $error
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sales $sales)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sales $sales)
{
    $request->validate([
        'broiler_id' => 'required|exists:broilers,id',
        'date_of_sale' => 'required|date',
        'number_of_birds_sold' => 'required|integer|min:0',
        'number_of_birds_per_crate' => 'required|integer|min:0',
        'total_weight' => 'required|numeric|min:0',
        'mortality' => 'required|integer|min:0',
        'weight_of_mortality' => 'required|numeric|min:0',
        'weight_of_crate' => 'required|numeric|min:0',
        'cost_per_bird' => 'required|numeric|min:0',
    ]);

    try {
        // Assign directly — $casts in the model handle numeric conversion
        $sales->broiler_id = $request->broiler_id;
        $sales->date_of_sale = $request->date_of_sale;
        $sales->number_of_birds_sold = $request->number_of_birds_sold;
        $sales->number_of_birds_per_crate = $request->number_of_birds_per_crate;
        $sales->total_weight = $request->total_weight;
        $sales->mortality = $request->mortality;
        $sales->weight_of_mortality = $request->weight_of_mortality;

        $sales->number_of_crates = $sales->number_of_birds_per_crate > 0
            ? ceil($sales->number_of_birds_sold / $sales->number_of_birds_per_crate)
            : 0;

        $sales->weight_of_crate = $request->weight_of_crate;
        $sales->weight_of_crates = $sales->number_of_crates * $sales->weight_of_crate;

        $sales->final_weight = max(0, $sales->total_weight - $sales->weight_of_mortality - $sales->weight_of_crates);
        $sales->final_number_of_birds = max(0, $sales->number_of_birds_sold - $sales->mortality);

        $sales->mean_weight = $sales->final_number_of_birds > 0
            ? round($sales->final_weight / $sales->final_number_of_birds, 2)
            : 0;

        $sales->cost_per_bird = $request->cost_per_bird;
        $sales->total_amount = $sales->final_number_of_birds * $sales->mean_weight * $sales->cost_per_bird;

        $sales->save();

        return response()->json($sales, 200);

    } catch (\Exception $error) {
        return response()->json([
            "error" => "Failed to update sales record.",
            "details" => $error->getMessage()
        ], 500);
    }
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sales $sales, $id)
    {
        try {
            $sales = Sales::findOrFail($id);
            $sales->delete();
            return response()->json("sales deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete item.",
                $error
            ], 500);
        }
    }
}
