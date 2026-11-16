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
    // Display all users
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

    // Store a new user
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

    // Display a specific user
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

    // Replace a user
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

    // Update selected user fields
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

    // Delete a user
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
            'message' => 'User deleted successfully.'
        ], 200);
    }
}
