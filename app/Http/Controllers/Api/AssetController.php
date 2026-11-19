<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Http\Resources\AssetResource;
use App\Http\Filters\AssetFilter;
use App\Http\Requests\StoreAssetRequest;
use App\Http\Requests\ReplaceAssetRequest;
use App\Http\Requests\UpdateAssetRequest;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    // Display assets based on user permissions
    public function index(Request $request)
    {
        if (!$this->isAble('viewAny', Asset::class)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view assets.'
            ], 403);
        }

        $allowedIncludes = ['assignedUser', 'creator'];

        $includes = array_intersect(
            explode(',', $request->query('include', '')),
            $allowedIncludes
        );

        $query = (new AssetFilter())->apply(
            Asset::query(),
            $request
        );

        // Staff can only see their own assets
        $user = $request->user();

        if (
            !$user->isAdmin() &&
            !$user->is_manager &&
            $user->role !== 'manager'
        ) {
            $query->where('created_by', $user->id);
        }

        if (!empty($includes)) {
            $query->with($includes);
        }

        $assets = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Assets retrieved successfully.',
            'data' => AssetResource::collection($assets)->resolve($request)
        ], 200);
    }

    // Store a new asset
    public function store(StoreAssetRequest $request)
    {
        if (!$this->isAble('create', Asset::class)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to create assets.'
            ], 403);
        }

        $attributes = $request->mappedAttributes();

        // Default creator is the logged-in user
        $attributes['created_by'] = $request->user()->id;

        // Admin or Manager can assign another existing creator
        if ($request->user()->tokenCan('asset:create')) {
            $validated = $request->validated();

            $creatorId = data_get(
                $validated,
                'data.attributes.createdBy'
            );

            if ($creatorId !== null) {
                $attributes['created_by'] = $creatorId;
            }
        }

        $asset = Asset::create($attributes);

        return response()->json([
            'success' => true,
            'message' => 'Asset created successfully.',
            'data' => (new AssetResource($asset))->resolve($request)
        ], 201);
    }

    // Display one asset
    public function show(Request $request, Asset $asset)
    {
        if (!$this->isAble('view', $asset)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view this asset.'
            ], 403);
        }

        $allowedIncludes = ['assignedUser', 'creator'];

        $includes = array_intersect(
            explode(',', $request->query('include', '')),
            $allowedIncludes
        );

        if (!empty($includes)) {
            $asset->load($includes);
        }

        return response()->json([
            'success' => true,
            'message' => 'Asset retrieved successfully.',
            'data' => (new AssetResource($asset))->resolve($request)
        ], 200);
    }

    // Replace an asset using PUT
    public function replace(ReplaceAssetRequest $request, Asset $asset)
    {
        if (!$this->isAble('replace', $asset)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to replace this asset.'
            ], 403);
        }

        $asset->update($request->mappedAttributes());

        return response()->json([
            'success' => true,
            'message' => 'Asset replaced successfully.',
            'data' => (new AssetResource($asset->fresh()))->resolve($request)
        ], 200);
    }

    // Update an asset using PATCH
    public function update(UpdateAssetRequest $request, Asset $asset)
    {
        if (!$this->isAble('update', $asset)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to update this asset.'
            ], 403);
        }

        $validated = $request->validated();

        $asset->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Asset updated successfully.',
            'data' => (new AssetResource($asset->fresh()))->resolve($request)
        ], 200);
    }

    // Delete an asset
    public function destroy(Asset $asset)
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
            'message' => 'Asset deleted successfully.'
        ], 200);
    }
}
