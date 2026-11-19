<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Permissions\V1\Abilities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Get abilities based on user role
    private function getAbilities(User $user): array
    {
        if (
            $user->role === 'admin' ||
            $user->role === 'manager' ||
            (bool) $user->is_manager
        ) {
            return Abilities::ABILITIES;
        }

        return [
            'asset:own:create',
            'asset:own:update',
            'asset:own:delete',
        ];
    }

    /**
     * @group Authentication
     *
     * Register a new account.
     *
     * @bodyParam name string required User name. Example: Juan Dela Cruz
     * @bodyParam email string required Unique email address. Example: juan@example.com
     * @bodyParam password string required Password with at least 8 characters. Example: password123
     * @bodyParam password_confirmation string required Confirm password. Example: password123
     *
     * @response 201 {
     *   "success": true,
     *   "message": "User registered successfully."
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Validation failed."
     * }
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff',
        ]);

        $abilities = $this->getAbilities($user);

        $token = auth('api')
            ->claims(['abilities' => $abilities])
            ->login($user);

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully.',
            'data' => [
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => auth('api')->factory()->getTTL() * 60,
            ]
        ], 201);
    }

    /**
     * @group Authentication
     *
     * Log in and obtain an access token.
     *
     * @bodyParam email string required User email. Example: juan@example.com
     * @bodyParam password string required User password. Example: password123
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Login successful."
     * }
     * @response 401 {
     *   "success": false,
     *   "message": "Invalid email or password."
     * }
     * @response 422 {
     *   "message": "The email field is required."
     * }
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.'
            ], 401);
        }

        $abilities = $this->getAbilities($user);

        $token = auth('api')
            ->claims(['abilities' => $abilities])
            ->login($user);

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'data' => [
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => auth('api')->factory()->getTTL() * 60,
            ]
        ], 200);
    }

    /**
     * @group Authentication
     *
     * Retrieve the authenticated user's profile.
     *
     * @authenticated
     *
     * @response 200 {
     *   "success": true,
     *   "message": "User profile retrieved successfully."
     * }
     * @response 401 {
     *   "message": "Unauthenticated."
     * }
     */
    public function profile()
    {
        return response()->json([
            'success' => true,
            'message' => 'User profile retrieved successfully.',
            'data' => auth('api')->user()
        ], 200);
    }

    /**
     * @group Authentication
     *
     * Log out the authenticated user.
     *
     * @authenticated
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Successfully logged out."
     * }
     * @response 401 {
     *   "message": "Unauthenticated."
     * }
     */
    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Successfully logged out.'
        ], 200);
    }
}
