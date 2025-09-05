<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Farms;
use App\Models\Roles;
use Illuminate\Http\Request;


class FarmsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Here, optionally authorize based on your rules.
        // If you want only admins to list all farms:
        $this->authorize('viewAny', Farms::class);

        try {
            $farms = Farms::all();
            return response()->json($farms);
        } catch (\Exception $error) {
            return response()->json([
                'error' => 'Failed to fetch farms.',
                'details' => $error->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request,)
    {
        // Authorize farm creation
        $this->authorize('create', Farms::class);

        $request->validate([
            'name' => 'required|string',
            'location_id' => 'required|exists:locations,id'
        ]);

        try {
            $farm = new Farms();
            $farm->name = $request->name;
            $farm->location_id = $request->location_id;
            $farm->save();


            return response()->json($farm);
        } catch (\Exception $exception) {
            return response()->json([
                "Error" => "Failed to create a farm.",
                'details' => $exception->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $farm = Farms::findOrFail($id);

            // Authorize view on this specific farm
            $this->authorize('view', $farm);

            return response()->json($farm);
        } catch (\Exception $exception) {
            return response()->json([
                "Error" => "Failed to fetch farm.",
                'details' => $exception->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'location_id' => 'required|exists:locations,id'
        ]);

        try {
            $farm = Farms::findOrFail($id);

            // Authorize update on this farm
            $this->authorize('update', $farm);

            $farm->name = $request->name;
            $farm->location_id = $request->location_id;
            $farm->save();

            return response()->json($farm);
        } catch (\Exception $exception) {
            return response()->json([
                "Error" => "Failed to update farm.",
                'details' => $exception->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $farm = Farms::findOrFail($id);

            // Authorize delete on this farm
            $this->authorize('delete', $farm);

            $farm->delete();
            return response()->json("Farm deleted successfully");
        } catch (\Exception $exception) {
            return response()->json([
                "Error" => "Failed to delete farm.",
                'details' => $exception->getMessage()
            ], 500);
        }
    }
}
