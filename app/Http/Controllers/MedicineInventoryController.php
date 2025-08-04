<?php

namespace App\Http\Controllers;

use App\Models\MedicineInventory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MedicineInventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         try {
            $medicine_inventory = MedicineInventory::all();
            return response()->json($medicine_inventory);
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
            'medicine_type_id' => 'required|string',
            'name'=> 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'unit_price' => 'required|integer|min:0',
            'total_amount' => 'required|integer|min:0'
        ]);

        try {
            $medicine_inventory = new MedicineInventory();
            $medicine_inventory->medicine_type_id = $request->medicine_type_id;
            $medicine_inventory->name = $request->name;
            $medicine_inventory->quantity = $request->quantity;
            $medicine_inventory->unit_price = $request->unit_price ?? 0;
            $medicine_inventory->total_amount = $medicine_inventory->quantity * $medicine_inventory->unit_price;
            $medicine_inventory->save();
            return response()->json($medicine_inventory);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create item.",
                $error
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(MedicineInventory $medicine_inventory,$id)
    {
        try {
            $medicine_inventory = MedicineInventory::findOrFail($id);
            return response()->json($medicine_inventory);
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
    public function edit(MedicineInventory $medicine_inventory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MedicineInventory $medicine_inventory,$id)
    {
        $request->validate([
            'medicine_type_id' => 'required|string',
            'name'=> 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'unit_price' => 'required|integer|min:0',
            'total_amount' => 'required|integer|min:0'
        ]);

        try {
            $medicine_inventory = MedicineInventory::findOrFail($id);
            $medicine_inventory->medicine_type_id = $request->medicine_type_id;
            $medicine_inventory->name = $request->name;
            $medicine_inventory->quantity = $request->quantity;
            $medicine_inventory->unit_price = $request->unit_price ?? 0;
            $medicine_inventory->total_amount = $medicine_inventory->quantity * $medicine_inventory->unit_price;
            $medicine_inventory->update();
            return response()->json($medicine_inventory);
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
    public function destroy(MedicineInventory $medicine_inventory,$id)
    {
        try {
            $medicine_inventory = MedicineInventory::findOrFail($id);
            $medicine_inventory->delete();
            return response()->json("medicine_inventory deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete item.",
                $error
            ], 500);
        }
    }
}
