<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Roles;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException as ValidationException;


class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'phone_number' => 'required|string|min:10',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        // Assign default role (example: 2 = "owner")
        $validated['role_id'] = 2;

        try {
            $user = User::create($validated);
            $token = $user->createToken('auth-token')->plainTextToken;

            return response()->json([
                'message' => 'Registration Successful!',
                'user' => $user->load('role'),
                'token' => $token,
                'abilities' => $user->abilities()
            ], 201);
        } catch (\Exception $exception) {
            return response()->json([
                "Error" => "Registration failed",
                $exception
            ], 500);
        }
    }
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required'
        ]);

        try {
            $user = User::where('email', $validated['email'])
                ->with('farm', 'role') // eager load farm + role
                ->first();
            if (!$user || !Hash::check($validated['password'], $user->password)) {
                throw ValidationException::withMessages([
                    'email' => ['The Provided Credentiald are Incorrect'],
                ]);
            }

            $token = $user->createToken('auth-token')->plainTextToken;

            return response()->json([
                'message' => 'Login Successful!',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role_id' => $user->role_id ? $user->role->name : null,
                    'farm' => $user->farm ? $user->farm->name : null, // ✅ show farm name
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ],
                'token' => $token
            ], 201);
        } catch (\Exception $exception) {
            return response()->json([
                "Error" => "Invalid Credentials!",
                $exception
            ], 500);
        }
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'Log Out successful'
        ]);
    }
}
