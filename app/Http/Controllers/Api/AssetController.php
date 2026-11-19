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
    /**
     * @group Assets
     *
     * Retrieve all assets available to the authenticated user.
     *
     * @authenticated
     *
     * @queryParam status string Filter assets by status. Example: Available
     * @queryParam sort string Sort assets by name, status, createdAt, or updatedAt. Example: name
     * @queryParam include string Include assignedUser or creator relationships. Example: creator
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Assets retrieved successfully.",
     *   "data": []
     * }
     * @response 403 {
     *   "success": false,
     *   "message": "You are not authorized to view assets."
     * }
     */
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

    /**
     * @group Assets
     *
     * Create a new asset.
     *
     * @authenticated
     *
     * @bodyParam data object required JSON API data object. Example: {"attributes":{"name":"Laptop Lenovo","serialNumber":"SN-998877","status":"Available"}}
     * @bodyParam data.attributes.name string required Asset name. Example: Laptop Lenovo
     * @bodyParam data.attributes.serialNumber string required Unique asset serial number. Example: SN-998877
     * @bodyParam data.attributes.status string required Asset status. Example: Available
     * @bodyParam data.attributes.createdBy integer optional User ID of the asset creator. Example: 2
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Asset created successfully.",
     *   "data": {}
     * }
     * @response 403 {
     *   "success": false,
     *   "message": "You are not authorized to create assets."
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Validation failed."
     * }
     */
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

    /**
     * @group Assets
     *
     * Retrieve a specific asset.
     *
     * @authenticated
     *
     * @urlParam asset integer required The ID of the asset. Example: 1
     * @queryParam include string Include assignedUser or creator relationships. Example: creator
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Asset retrieved successfully.",
     *   "data": {}
     * }
     * @response 403 {
     *   "success": false,
     *   "message": "You are not authorized to view this asset."
     * }
     * @response 404 {
     *   "message": "Not Found"
     * }
     */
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

    /**
     * @group Assets
     *
     * Replace an asset using PUT.
     *
     * @authenticated
     *
     * @urlParam asset integer required The ID of the asset. Example: 1
     * @bodyParam data object required JSON API data object. Example: {"attributes":{"name":"Laptop Lenovo","serialNumber":"SN-998877","status":"Available"}}
     * @bodyParam data.attributes.name string required Asset name. Example: Laptop Lenovo
     * @bodyParam data.attributes.serialNumber string required Asset serial number. Example: SN-998877
     * @bodyParam data.attributes.status string required Asset status. Example: Available
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Asset replaced successfully.",
     *   "data": {}
     * }
     * @response 403 {
     *   "success": false,
     *   "message": "You are not authorized to replace this asset."
     * }
     * @response 422 {
     *   "message": "Validation failed."
     * }
     */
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

    /**
     * @group Assets
     *
     * Update selected asset fields using PATCH.
     *
     * @authenticated
     *
     * @urlParam asset integer required The ID of the asset. Example: 1
     * @bodyParam name string optional Asset name. Example: Laptop Lenovo
     * @bodyParam serial_number string optional Unique asset serial number. Example: SN-998877
     * @bodyParam status string optional Asset status. Example: Available
     * @bodyParam created_by integer optional Creator user ID. Example: 2
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Asset updated successfully.",
     *   "data": {}
     * }
     * @response 403 {
     *   "success": false,
     *   "message": "You are not authorized to update this asset."
     * }
     * @response 422 {
     *   "message": "Validation failed."
     * }
     */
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

    /**
     * @group Assets
     *
     * Delete a specific asset.
     *
     * @authenticated
     *
     * @urlParam asset integer required The ID of the asset. Example: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Asset deleted successfully."
     * }
     * @response 403 {
     *   "success": false,
     *   "message": "You are not authorized to delete this asset."
     * }
     * @response 404 {
     *   "message": "Not Found"
     * }
     */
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
