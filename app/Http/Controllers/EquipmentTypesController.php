<?php

namespace App\Http\Controllers;

use App\Models\equipment_types;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EquipmentTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $equipment_types = equipment_types::all();
            return response()->json($equipment_types);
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
            $equipment_types = new equipment_types();
            $equipment_types->type = $request->type;
            $equipment_types->save();
            return response()->json($equipment_types);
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
    public function show(equipment_types $equipment_types, $id)
    {
        try {
            $equipment_types = equipment_types::findOrFail($id);
            return response()->json($equipment_types);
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
    public function edit(equipment_types $equipment_types)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, equipment_types $equipment_types, $id)
    {
        $request->validate([
            'type' => 'required|string',
        ]);

        try {
            $equipment_types = equipment_types::findOrFail($id);
            $equipment_types->type = $request->type;
            $equipment_types->update();
            return response()->json($equipment_types);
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
    public function destroy(equipment_types $equipment_types, $id)
    {
        try {
            $equipment_types = equipment_types::findOrFail($id);
            $equipment_types->delete();
            return response()->json("Type deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete type.",
                $error
            ], 500);
        }
    }
}
