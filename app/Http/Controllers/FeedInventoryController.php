<?php

namespace App\Http\Controllers;

use App\Models\FeedInventory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FeedInventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $feed_inventory = FeedInventory::all();
            return response()->json($feed_inventory);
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
            'feed_type_id' => 'required|string',
            'quantity' => 'required|integer|min:0',
            'unit_price' => 'required|integer|min:0',
            'total_amount' => 'required|integer|min:0'
        ]);

        try {
            $feed_inventory = new FeedInventory();
            $feed_inventory->feed_type_id = $request->feed_type_id;
            $feed_inventory->quantity = $request->quantity;
            $feed_inventory->unit_price = $request->unit_price ?? 0;
            $feed_inventory->total_amount = $feed_inventory->quantity * $feed_inventory->unit_price;
            $feed_inventory->save();
            return response()->json($feed_inventory);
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
    public function show(FeedInventory $feed_inventory,$id)
    {
        try {
            $feed_inventory = FeedInventory::findOrFail($id);
            return response()->json($feed_inventory);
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
    public function edit(FeedInventory $feed_inventory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FeedInventory $feed_inventory,$id)
    {
         $request->validate([
            'feed_type_id' => 'required|string',
            'quantity' => 'required|integer|min:0',
            'unit_price' => 'required|integer|min:0',
            'total_amount' => 'required|integer|min:0'
        ]);

        try {
            $feed_inventory = FeedInventory::findOrFail($id);
            $feed_inventory->feed_type_id = $request->feed_type_id;
            $feed_inventory->quantity = $request->quantity;
            $feed_inventory->unit_price = $request->unit_price ?? 0;
            $feed_inventory->total_amount = $feed_inventory->quantity * $feed_inventory->unit_price;
            $feed_inventory->update();
            return response()->json($feed_inventory);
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
    public function destroy(FeedInventory $feed_inventory,$id)
    {
        
        try {
            $feed_inventory = FeedInventory::findOrFail($id);
            $feed_inventory->delete();
            return response()->json("feed_inventory deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete item.",
                $error
            ], 500);
        }
    }
}
