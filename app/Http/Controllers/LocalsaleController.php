<?php

namespace App\Http\Controllers;

use App\Models\Localsale;
use Illuminate\Http\Request;

class LocalsaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $localsale = Localsale::all();
            return response()->json($localsale);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch localsale.",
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
            'cost_per_bird' => 'required|numeric|min:0',
        ]);
        try {
            $localsale = new Localsale();

            $localsale->broiler_id = $request->broiler_id;
            $localsale->date_of_sale = $request->date_of_sale;
            $localsale->number_of_birds_sold = $request->number_of_birds_sold;
            $localsale->cost_per_bird = $request->cost_per_bird;
            $localsale->total_amount = $localsale->number_of_birds_sold  * $localsale->cost_per_bird;
            $localsale->save();
            return response()->json($localsale, 201);
        } catch (\Exception $error) {
            return response()->json([
                "error" => "Failed to create a sale record.",
                "details" => $error->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(localsale $localsale, $id)
    {
        try {
            $localsale = Localsale::findOrFail($id);
            return response()->json($localsale);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch sale.",
                $error
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(localsale $localsale)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, localsale $localsale)
    {
        $request->validate([
            'broiler_id' => 'required|exists:broilers,id',
            'date_of_sale' => 'required|date',
            'number_of_birds_sold' => 'required|integer|min:0',
            'cost_per_bird' => 'required|numeric|min:0',
        ]);
        try {
            $localsale = new Localsale();

            $localsale->broiler_id = $request->broiler_id;
            $localsale->date_of_sale = $request->date_of_sale;
            $localsale->number_of_birds_sold = $request->number_of_birds_sold;
            $localsale->cost_per_bird = $request->cost_per_bird;
            $localsale->total_amount = $localsale->number_of_birds_sold  * $localsale->cost_per_bird;
            $localsale->save();
            return response()->json($localsale, 201);
        } catch (\Exception $error) {
            return response()->json([
                "error" => "Failed to update a sale record.",
                "details" => $error->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(localsale $localsale, $id)
    {
        try {
            $localsale = Localsale::findOrFail($id);
            $localsale->delete();
            return response()->json("Sale deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete sale.",
                $error
            ], 500);
        }
    }
}
