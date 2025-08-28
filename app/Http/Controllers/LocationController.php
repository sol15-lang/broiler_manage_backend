<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     try {
            $location = location::all();
            return response()->json(data: $location);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch locations.",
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
            'name' => 'required|string',
        ]);

        try {
            $location = new location();
            $location->name = $request->name;
            $location->save();
            return response()->json($location);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create a location.",
                $error
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(location $location,$id)
    {
        try {
            $location = location::findOrFail($id);
            return response()->json($location);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch location.",
                $error
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(location $location)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, location $location,$id)
    {
        
        $request->validate([
            'location' => 'required|string',
        ]);

        try {
            $location = location::findOrFail($id);
            $location->location = $request->location;
            $location->update();
            return response()->json($location);
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to update location .",
                $error
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(location $location,$id)
    {
         try {
            $location = location::findOrFail($id);
            $location->delete();
            return response()->json("Location deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete location.",
                $error
            ], 500);
        }
    }
}
