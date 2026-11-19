<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Requests\Api\V1\ReplaceUserRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * @group Users
     *
     * Retrieve all users.
     *
     * @authenticated
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Users retrieved successfully.",
     *   "data": []
     * }
     * @response 403 {
     *   "success": false,
     *   "message": "You are not authorized to view users."
     * }
     */
    public function index()
    {
        if (!$this->isAble('viewAny', User::class)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view users.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Users retrieved successfully.',
            'data' => User::all()
        ], 200);
    }

    /**
     * @group Users
     *
     * Create a new user.
     *
     * @authenticated
     *
     * @bodyParam name string required User name. Example: Juan Dela Cruz
     * @bodyParam email string required Unique email. Example: juan@example.com
     * @bodyParam password string required Password. Example: password123
     * @bodyParam role string required User role. Example: staff
     *
     * @response 201 {
     *   "success": true,
     *   "message": "User created successfully."
     * }
     * @response 403 {
     *   "success": false,
     *   "message": "You are not authorized to create users."
     * }
     * @response 422 {
     *   "message": "Validation failed."
     * }
     */
    public function store(StoreUserRequest $request)
    {
        if (!$this->isAble('create', User::class)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to create users.'
            ], 403);
        }

        $user = User::create($request->mappedAttributes());

        return response()->json([
            'success' => true,
            'message' => 'User created successfully.',
            'data' => $user
        ], 201);
    }

    /**
     * @group Users
     *
     * Retrieve a specific user.
     *
     * @authenticated
     *
     * @urlParam user integer required User ID. Example: 2
     *
     * @response 200 {
     *   "success": true,
     *   "message": "User retrieved successfully."
     * }
     * @response 403 {
     *   "success": false,
     *   "message": "You are not authorized to view this user."
     * }
     * @response 404 {
     *   "message": "Not Found"
     * }
     */
    public function show(User $user)
    {
        if (!$this->isAble('view', $user)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view this user.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'User retrieved successfully.',
            'data' => $user
        ], 200);
    }

    /**
     * @group Users
     *
     * Replace a user using PUT.
     *
     * @authenticated
     *
     * @urlParam user integer required User ID. Example: 2
     *
     * @response 200 {
     *   "success": true,
     *   "message": "User replaced successfully."
     * }
     * @response 403 {
     *   "success": false,
     *   "message": "You are not authorized to replace this user."
     * }
     * @response 422 {
     *   "message": "Validation failed."
     * }
     */
    public function replace(ReplaceUserRequest $request, User $user)
    {
        if (!$this->isAble('replace', $user)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to replace this user.'
            ], 403);
        }

        $user->update($request->mappedAttributes());

        return response()->json([
            'success' => true,
            'message' => 'User replaced successfully.',
            'data' => $user->fresh()
        ], 200);
    }

    /**
     * @group Users
     *
     * Update selected user fields using PATCH.
     *
     * @authenticated
     *
     * @urlParam user integer required User ID. Example: 2
     *
     * @response 200 {
     *   "success": true,
     *   "message": "User updated successfully."
     * }
     * @response 403 {
     *   "success": false,
     *   "message": "You are not authorized to update this user."
     * }
     * @response 422 {
     *   "message": "Validation failed."
     * }
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        if (!$this->isAble('update', $user)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to update this user.'
            ], 403);
        }

        $user->update($request->mappedAttributes());

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully.',
            'data' => $user->fresh()
        ], 200);
    }

    /**
     * @group Users
     *
     * Delete a specific user.
     *
     * @authenticated
     *
     * @urlParam user integer required User ID. Example: 2
     *
     * @response 200 {
     *   "success": true,
     *   "message": "User deleted successfully."
     * }
     * @response 403 {
     *   "success": false,
     *   "message": "You are not authorized to delete this user."
     * }
     * @response 404 {
     *   "message": "Not Found"
     * }
     */
    public function destroy(User $user)
    {
        if (!$this->isAble('delete', $user)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to delete this user.'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully.',
        ], 200);
    }
}