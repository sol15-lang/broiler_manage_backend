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
            'broiler_id' => 'required|string',
            'date_of_sale' => 'required|date',
            'number_of_birds_sold' => 'required|integer|min:0',
            'mean_weight' => 'required|numeric|min:0',
            'cost_per_bird' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
        ]);

        try {
            $sales = new Sales();
            $sales->broiler_id = $request->broiler_id;
            $sales->date_of_sale = $request->date_of_sale;
            $sales->number_of_birds_sold = $request->number_of_birds_sold ?? 0;
            $sales->mean_weight = $request->mean_weight ?? 0;
            $sales->cost_per_bird = $request->cost_per_bird ?? 0;
            $sales->total_amount = $sales->number_of_birds * $sales->mean_weight * $sales->cost_per_bird;
            $sales->save();
            return response()->json($sales);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create a item.",
                $error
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
    public function update(Request $request, Sales $sales, $id)
    {
        $request->validate([
            'broiler_id' => 'required|string',
            'date_of_sale' => 'required|date',
            'number_of_birds_sold' => 'required|integer|min:0',
            'mean_weight' => 'required|numeric|min:0',
            'cost_per_birds' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
        ]);

        try {
            $sales = Sales::findOrFail($id);
            $sales->broiler_id = $request->broiler_id;
            $sales->date_of_sale = $request->date_of_sale;
            $sales->number_of_birds_sold = $request->number_of_birds_sold ?? 0;
            $sales->mean_weight = $request->mean_weight ?? 0;
            $sales->cost_per_birds = $request->cost_per_birds ?? 0;
            $sales->total_amount = $sales->number_of_birds * $sales->mean_weight * $sales->cost_per_birds;
            $sales->update();
            return response()->json($sales);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to update item.",
                $error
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
