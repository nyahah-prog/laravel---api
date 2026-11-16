<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\User;
use App\Http\Resources\AssetResource;
use App\Http\Filters\AssetFilter;
use App\Http\Requests\StoreAssetRequest;
use App\Http\Requests\ReplaceAssetRequest;
use App\Http\Requests\UpdateAssetRequest;
use Illuminate\Http\Request;

class UserAssetController extends Controller
{
    // Display assets assigned to a specific user
    public function index(Request $request, User $user)
    {
        $query = (new AssetFilter())->apply(
            $user->assets()->getQuery(),
            $request
        );

        $assets = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'User assets retrieved successfully.',
            'data' => AssetResource::collection($assets)->resolve($request)
        ], 200);
    }

    // Create an asset for a specific user
    public function store(StoreAssetRequest $request, User $user)
    {
        if (!$this->isAble('create', Asset::class)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to create assets.'
            ], 403);
        }

        // Staff can only create assets for themselves
        if (
            $request->user()->tokenCan('asset:own:create') &&
            $request->user()->id !== $user->id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'You can only create assets for yourself.'
            ], 403);
        }

        $attributes = $request->mappedAttributes();

        $attributes['created_by'] = $request->user()->id;

        $asset = $user->assets()->create($attributes);

        return response()->json([
            'success' => true,
            'message' => 'User asset created successfully.',
            'data' => (new AssetResource($asset))->resolve($request)
        ], 201);
    }

    // Replace an asset assigned to the specified user
    public function replace(
        ReplaceAssetRequest $request,
        User $user,
        Asset $asset
    ) {
        if (!$this->isAble('replace', $asset)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to replace this asset.'
            ], 403);
        }

        $asset->update($request->mappedAttributes());

        return response()->json([
            'success' => true,
            'message' => 'User asset replaced successfully.',
            'data' => (new AssetResource($asset->fresh()))->resolve($request)
        ], 200);
    }

    // Update selected asset fields
    public function update(
        UpdateAssetRequest $request,
        User $user,
        Asset $asset
    ) {
        if (!$this->isAble('update', $asset)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to update this asset.'
            ], 403);
        }

        $asset->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'User asset updated successfully.',
            'data' => (new AssetResource($asset->fresh()))->resolve($request)
        ], 200);
    }

    // Delete an asset
    public function destroy(User $user, Asset $asset)
    {
        if (!$this->isAble('delete', $asset)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to delete this asset.'
            ], 403);
        }

        $asset->delete();

        return response()->json([
            'success' => true,
            'message' => 'User asset deleted successfully.'
        ], 200);
    }
}
