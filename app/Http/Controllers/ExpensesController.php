<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Expenses;
use App\Models\Inventories;
use Illuminate\Http\Request;

class ExpensesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $expenses = Expenses::all();
            return response()->json(data: $expenses);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch Expenses.",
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
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'unit' => 'nullable|string',
            'expense_date' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);

        try {
            //  Calculate total cost
            $totalCost = $request->amount * $request->quantity;

            //  Save to expenses table
            $expense = new Expenses();
            $expense->broiler_id = $request->broiler_id;
            $expense->category_id = $request->category_id;
            $expense->amount = $request->amount;
            $expense->quantity = $request->quantity;
            $expense->unit = $request->unit;
            $expense->expense_date = $request->expense_date ?? now();
            $expense->notes = $request->notes;
            $expense->total_cost = $totalCost;
            $expense->save();

            //  Check if category is NOT general before updating inventory
            $category = \App\Models\Categories::find($request->category_id);
            if ($category && $category->category_type === 'general' && $request->quantity > 0) {
                return response()->json([
                    'Error' => 'Inventory update not allowed for general category types like Transport, Labor, or Electricity.'
                ], 422);
            }

            if ($category && $category->category_type !== 'general') {
                $inventory = Inventories::firstOrNew(['category_id' => $request->category_id]);
                $inventory->unit = $inventory->unit ?? $request->unit;
                $inventory->quantity = ($inventory->quantity ?? 0) + $request->quantity;
                $inventory->save();
            }

            return response()->json($expense);
        } catch (\Exception $error) {
            return response()->json([
                'Error' => 'Failed to record expense.',
                'Message' => $error->getMessage()
            ], 500);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(Expenses $expenses, $id)
    {
        try {
            $expenses = Expenses::findOrFail($id);
            return response()->json($expenses);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch Expense.",
                $error
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expenses $expenses)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'broiler_id' => 'required|exists:broilers,id',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'unit' => 'nullable|string',
            'expense_date' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);

        try {
            $expense = Expenses::findOrFail($id);

            //  Calculate change in quantity for inventory update
            $oldQuantity = $expense->quantity;
            $quantityDiff = $request->quantity - $oldQuantity;

            //  Calculate new total cost
            $totalCost = $request->amount * $request->quantity;

            // Update expense record
            $expense->broiler_id = $request->broiler_id;
            $expense->category_id = $request->category_id;
            $expense->amount = $request->amount;
            $expense->quantity = $request->quantity;
            $expense->unit = $request->unit;
            $expense->expense_date = $request->expense_date ?? now();
            $expense->notes = $request->notes;
            $expense->total_cost = $totalCost;
            $expense->save();

            $category = \App\Models\Categories::find($request->category_id);

            if ($category && $category->category_type === 'general' && $request->quantity > 0) {
                return response()->json([
                    'Error' => 'Inventory update not allowed for general category types like Transport, Labor, or Electricity.'
                ], 422);
            }

            if ($category && $category->category_type !== 'general') {
                $inventory = Inventories::firstOrNew(['category_id' => $request->category_id]);
                $inventory->unit = $inventory->unit ?? $request->unit;
                $inventory->quantity = ($inventory->quantity ?? 0) + $quantityDiff;
                $inventory->save();
            }

            return response()->json($expense);
        } catch (\Exception $error) {
            return response()->json([
                'Error' => 'Failed to update expense.',
                'Message' => $error->getMessage()
            ], 500);
        }
    }

    public function summaryPerBatch()
    {
        try {
            $summaries = \App\Models\Broiler::with(['expenses.category'])
                ->withSum('expenses as total_expenses', 'total_amount')
                ->get()
                ->map(function ($broiler) {
                    return [
                        'batch_id' => $broiler->id,
                        'batch_name' => $broiler->batch_name,
                        'farm_id' => $broiler->farm_id,
                        'total_expenses' => $broiler->total_expenses,
                        'detailed_expenses' => $broiler->expenses->map(function ($expense) {
                            return [
                                'category' => $expense->category->name ?? 'N/A',
                                'type' => $expense->category->category_type ?? 'N/A',
                                'quantity' => $expense->quantity,
                                'amount' => $expense->amount,
                                'total_amount' => $expense->total_amount,
                            ];
                        }),
                    ];
                });

            return response()->json($summaries);
        } catch (\Exception $error) {
            return response()->json([
                'error' => 'Failed to generate batch expense summary.',
                'message' => $error->getMessage()
            ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expenses $expenses, $id)
    {
        try {
            $expenses = Expenses::findOrFail($id);
            $expenses->delete();
            return response()->json("Expense deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete Expense.",
                $error
            ], 500);
        }
    }
}
