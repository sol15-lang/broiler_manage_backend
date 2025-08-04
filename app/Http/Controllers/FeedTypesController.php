<?php

namespace App\Http\Controllers;

use App\Models\FeedTypes;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FeedTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         try {
            $feed_types = FeedTypes::all();
            return response()->json(data: $feed_types);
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
            $feed_types = new FeedTypes();
            $feed_types->type = $request->type;
            $feed_types->save();
            return response()->json($feed_types);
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
    public function show(FeedTypes $feed_types,$id)
    {
        try {
            $feed_types = FeedTypes::findOrFail($id);
            return response()->json($feed_types);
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
    public function edit(FeedTypes $feed_types)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FeedTypes $feed_types,$id)
    {
        $request->validate([
            'type' => 'required|string',
        ]);

        try {
            $feed_types = FeedTypes::findOrFail($id);
            $feed_types->type = $request->type;
            $feed_types->update();
            return response()->json($feed_types);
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
    public function destroy(FeedTypes $feed_types,$id)
    {
        try {
            $feed_types = FeedTypes::findOrFail($id);
            $feed_types->delete();
            return response()->json("Type deleted successfully");
        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete type.",
                $error
            ], 500);
        }
    }
}
