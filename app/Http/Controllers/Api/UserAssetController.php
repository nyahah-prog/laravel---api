<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Resources\AssetResource;
use Illuminate\Http\Request;

class UserAssetController extends Controller
{
    // Display assets assigned to a specific user
    public function index(Request $request, User $user)
    {
        $query = $user->assignedAssets();

        // Filter assets by status
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $assets = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'User assets retrieved successfully.',
            'data' => AssetResource::collection($assets)->resolve($request)
        ], 200);
    }
}
