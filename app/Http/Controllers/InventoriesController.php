<?php

namespace App\Http\Controllers;

use App\Models\Broiler;
use App\Models\Inventories;
use App\Models\Categories;
use Illuminate\Http\Request;

class InventoriesController extends Controller
{
    /**
     * Display a listing of the inventory.
     */
    public function index()
    {
        try {
            $inventories = Inventories::with('category')->get();
            return response()->json($inventories);
        } catch (\Exception $error) {
            return response()->json([
                'Error' => 'Failed to fetch inventory.',
                'Message' => $error->getMessage()
            ], 500);
        }
    }

    /**
     * Display a single inventory item.
     */
    public function show($id)
    {
        try {
            $inventory = Inventories::with('category')->findOrFail($id);
            return response()->json($inventory);
        } catch (\Exception $error) {
            return response()->json([
                'Error' => 'Failed to find inventory item.',
                'Message' => $error->getMessage()
            ], 404);
        }
    }

    /**
     * Store a new inventory item (should usually happen automatically via Expenses).
     */
    public function store(Request $request)
    {
        $request->validate([
            'broiler_id' => 'required|exists:broilers,id',
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer|min:0',
            'unit' => 'nullable|string',
        ]);

        $category = Categories::find($request->category_id);

        // Prevent adding general category to inventory
        if ($category->category_type === 'general') {
            return response()->json(['error' => 'Cannot log inventory for general categories.'], 422);
        }

        try {
            $inventory = Inventories::updateOrCreate(
                [
                    'broiler_id' => $request->broiler_id,
                    'category_id' => $request->category_id
                ],
                [
                    'quantity' => $request->quantity,
                    'unit' => $request->unit
                ]
            );

            return response()->json($inventory, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to save inventory.', 'message' => $e->getMessage()], 500);
        }
    }


    /**
     * Update inventory manually.
     */

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'unit' => 'nullable|string',
        ]);

        $inventory = Inventories::findOrFail($id);
        $category = $inventory->category;

        if ($category->category_type === 'general') {
            return response()->json(['error' => 'Cannot update inventory for general categories.'], 422);
        }

        try {
            $inventory->quantity = $request->quantity;
            $inventory->unit = $request->unit;
            $inventory->save();

            return response()->json($inventory);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update inventory.', 'message' => $e->getMessage()], 500);
        }
    }


    public function summaryByBatchAndCategoryType()
    {
        try {
            $batches = Broiler::with(['inventories.category'])->get();

            $summary = $batches->map(function ($batch) {
                $grouped = $batch->inventories
                    ->groupBy(fn($item) => $item->category->category_type)
                    ->map(function ($items, $type) {
                        return [
                            'total_quantity' => $items->sum('quantity'),
                            'items' => $items->map(function ($item) {
                                return [
                                    'category_name' => $item->category->name,
                                    'quantity' => $item->quantity,
                                ];
                            })->values()
                        ];
                    });

                return [
                    'batch_id' => $batch->id,
                    'batch_name' => $batch->batch_name,
                    'summary_by_category' => $grouped
                ];
            });

            return response()->json($summary);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to summarize inventory by batch and category.',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Remove an inventory item.
     */
    public function destroy($id)
    {
        try {
            $inventory = Inventories::findOrFail($id);
            $inventory->delete();

            return response()->json('Inventory deleted successfully');
        } catch (\Exception $error) {
            return response()->json([
                'Error' => 'Failed to delete inventory.',
                'Message' => $error->getMessage()
            ], 500);
        }
    }
}
