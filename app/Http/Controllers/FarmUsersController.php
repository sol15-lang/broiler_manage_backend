<?php

namespace App\Http\Controllers;

use App\Models\Farms;
use App\Models\User;
use App\Models\Roles;
use Illuminate\Http\Request;

class FarmUsersController extends Controller
{
    /**
     * Attach a user to a farm with a role.
     */
    public function store(Request $request, Farms $farm)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        // Prevent duplicate entries
        if ($farm->users()->where('user_id', $validated['user_id'])->exists()) {
            return response()->json(['error' => 'User already assigned to this farm.'], 400);
        }

        $farm->users()->attach($validated['user_id'], ['role_id' => $validated['role_id']]);

        return response()->json(['message' => 'User added to farm successfully.']);
    }

    /**
     * Update a user's role in a farm.
     */
    public function update(Request $request, Farms $farm, User $user)
    {
        $validated = $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        if (!$farm->users()->where('user_id', $user->id)->exists()) {
            return response()->json(['error' => 'User not found in this farm.'], 404);
        }

        $farm->users()->updateExistingPivot($user->id, ['role_id' => $validated['role_id']]);

        return response()->json(['message' => 'User role updated successfully.']);
    }

    /**
     * Remove a user from a farm.
     */
    public function destroy(Farms $farm, User $user)
    {
        if (!$farm->users()->where('user_id', $user->id)->exists()) {
            return response()->json(['error' => 'User not found in this farm.'], 404);
        }

        $farm->users()->detach($user->id);

        return response()->json(['message' => 'User removed from farm successfully.']);
    }
}
