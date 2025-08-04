<?php

namespace App\Http\Controllers;

use App\Models\MedicineTypes;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MedicineTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $medicine_types = MedicineTypes::all();
            return response()->json(data: $medicine_types);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch type.",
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
            'type' => 'required|string',
        ]);

        try {
            $medicine_types = new MedicineTypes();
            $medicine_types->type = $request->type;
            $medicine_types->save();
            return response()->json($medicine_types);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create a type.",
                $error
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(MedicineTypes $medicine_types,$id)
    {
        try {
            $medicine_types = MedicineTypes::findOrFail($id);
            return response()->json($medicine_types);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch type.",
                $error
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MedicineTypes $medicine_types)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MedicineTypes $medicine_types,$id)
    {
         $request->validate([
            'type' => 'required|string',
        ]);

        try {
            $medicine_types = MedicineTypes::findOrFail($id);
            $medicine_types->type = $request->type;
            $medicine_types->update();
            return response()->json($medicine_types);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to update type .",
                $error
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicineTypes $medicine_types,$id)
    {
        try {
            $medicine_types = MedicineTypes::findOrFail($id);
            $medicine_types->delete();
            return response()->json("Type deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete type.",
                $error
            ], 500);
        }
    }
}
