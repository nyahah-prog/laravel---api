<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Resources\AssetResource;
use App\Http\Filters\AssetFilter;
use Illuminate\Http\Request;

class UserAssetController extends Controller
{
    // Display assets assigned to a specific user
    public function index(Request $request, User $user)
    {
        $query = (new AssetFilter())->apply(
            $user->assignedAssets(),
            $request
        );

        $assets = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'User assets retrieved successfully.',
            'data' => AssetResource::collection($assets)->resolve($request)
        ], 200);
    }
}
