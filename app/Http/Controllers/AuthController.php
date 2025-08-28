<?php

namespace App\Http\Controllers;

use App\Models\Roles;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'farm_id' => 'required|exists:farms,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        DB::beginTransaction();

        try {
            // Create user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            // Attach user to farm with role
            $user->farms()->attach($validated['farm_id'], [
                'role_id' => $validated['role_id'],
            ]);

            // Get abilities for the assigned role
            $role = Roles::find($validated['role_id']);
            $abilities = $role ? $this->getAbilitiesForRole($role->name) : [];

            // Create token with abilities/scopes
            $token = $user->createToken('auth-token', $abilities)->plainTextToken;

            DB::commit();

            return response()->json([
                'message' => 'Registration Successful!',
                'user' => $user,
                'farms' => $this->getUserFarmsWithRoles($user),
                'token' => $token,
                'abilities' => $abilities,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Registration failed',
                'details' => $e->getMessage(),
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        try {
            $user = User::where('email', $validated['email'])->first();

            if (!$user || !Hash::check($validated['password'], $user->password)) {
                throw ValidationException::withMessages([
                    'email' => ['The provided credentials are incorrect.'],
                ]);
            }

            // Gather all role IDs the user has across farms
            $roleNames = $user->farms()->withPivot('role_id')->get()
                ->map(function ($farm) {
                    return strtolower(optional($farm->pivotRole)->name);
                })
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            // Collect abilities from all roles (flattened)
            $abilities = [];
            foreach ($roleNames as $roleName) {
                $abilities = array_merge($abilities, $this->getAbilitiesForRole($roleName));
            }
            $abilities = array_unique($abilities);

            // Create token with abilities
            $token = $user->createToken('auth-token', $abilities)->plainTextToken;

            return response()->json([
                'message' => 'Login Successful!',
                'user' => $user,
                'farms' => $this->getUserFarmsWithRoles($user),
                'token' => $token,
                'abilities' => $abilities,
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'error' => 'Login failed',
                'details' => $exception->getMessage(),
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Log Out successful',
        ]);
    }

    /**
     * Helper: get abilities for a given role name
     */
    protected function getAbilitiesForRole(string $roleName): array
    {
        // Customize abilities per your app needs
        return match (strtolower($roleName)) {
            'admin' => ['manage-users', 'manage-farms', 'manage-sales', 'manage-expenses'],
            'manager' => ['manage-farms', 'manage-sales', 'manage-expenses'],
            'owner' => ['manage-sales'],
            default => [],
        };
    }

    /**
     * Helper: format user farms with role info
     */
    protected function getUserFarmsWithRoles(User $user)
    {
        return $user->farms()->with(['pivotRole'])->get()->map(function ($farm) {
            return [
                'farm_id' => $farm->id,
                'farm_name' => $farm->name,
                'role_id' => $farm->pivot->role_id,
                'role_name' => $farm->pivotRole->name ?? null,
            ];
        });
    }
}
