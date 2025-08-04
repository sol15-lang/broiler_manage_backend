<?php

namespace App\Http\Controllers;

use App\Models\equipment_inventory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EquipmentInventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $equipment_inventory = equipment_inventory::all();
            return response()->json($equipment_inventory);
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
            'equipment_type_id' => 'required|string',
            'status' => 'required|in:new,old,damaged',
            'quantity' => 'required|integer|min:0',
            'unit_price' => 'required|integer|min:0',
            'total_amount' => 'required|integer|min:0'
        ]);

        try {
            $equipment_inventory = new equipment_inventory();
            $equipment_inventory->equipment_type_id = $request->equipment_type_id;
            $equipment_inventory->status = $request->status;
            $equipment_inventory->quantity = $request->quantity;
            $equipment_inventory->unit_price = $request->unit_price ?? 0;
            $equipment_inventory->total_amount = $equipment_inventory->quantity * $equipment_inventory->unit_price;
            $equipment_inventory->save();
            return response()->json($equipment_inventory);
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
    public function show(equipment_inventory $equipment_inventory, $id)
    {
        try {
            $equipment_inventory = equipment_inventory::findOrFail($id);
            return response()->json($equipment_inventory);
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
    public function edit(equipment_inventory $equipment_inventory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, equipment_inventory $equipment_inventory, $id)
    {
        $request->validate([
            'equipment_type_id' => 'required|string',
            'status' => 'required|in:new,old,damaged',
            'quantity' => 'required|integer|min:0',
            'unit_price' => 'required|integer|min:0',
            'total_amount' => 'required|integer|min:0'
        ]);

        try {
            $equipment_inventory = equipment_inventory::findOrFail($id);
            $equipment_inventory->equipment_type_id = $request->equipment_type_id;
            $equipment_inventory->status = $request->status;
            $equipment_inventory->quantity = $request->quantity;
            $equipment_inventory->unit_price = $request->unit_price ?? 0;
            $equipment_inventory->total_amount = $equipment_inventory->quantity * $equipment_inventory->unit_price;
            $equipment_inventory->update();
            return response()->json($equipment_inventory);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to update item .",
                $error
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(equipment_inventory $equipment_inventory, $id)
    {
        try {
            $equipment_inventory = equipment_inventory::findOrFail($id);
            $equipment_inventory->delete();
            return response()->json("Item deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete item.",
                $error
            ], 500);
        }
    }
}
