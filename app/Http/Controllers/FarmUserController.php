<?php

namespace App\Http\Controllers;

use App\Models\FarmUser;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class FarmUserController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Authorize viewing all farm users - typically only admins/managers
        $this->authorize('viewAny', FarmUser::class);

        try {
            $farmUsers = FarmUser::with(['user', 'farm', 'role'])->get();
            return response()->json($farmUsers);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch farm users.',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'farm_id' => 'required|exists:farms,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        // Authorize creating a farm user assignment for the given farm
        $this->authorize('create', [FarmUser::class, $request->farm_id]);

        try {
            $farmUser = FarmUser::create($request->only(['user_id', 'farm_id', 'role_id']));
            return response()->json($farmUser, 201);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to assign farm user.',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $farmUser = FarmUser::with(['user', 'farm', 'role'])->findOrFail($id);

            // Authorize viewing this specific farm user assignment
            $this->authorize('view', $farmUser);

            return response()->json($farmUser);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Farm user not found.',
                'details' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'farm_id' => 'required|exists:farms,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        try {
            $farmUser = FarmUser::findOrFail($id);

            // Authorize update on this farm user assignment
            $this->authorize('update', $farmUser);

            $farmUser->update($request->only(['user_id', 'farm_id', 'role_id']));
            return response()->json($farmUser);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update farm user.',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $farmUser = FarmUser::findOrFail($id);

            // Authorize delete on this farm user assignment
            $this->authorize('delete', $farmUser);

            $farmUser->delete();
            return response()->json(['message' => 'Farm user deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to delete farm user.',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
