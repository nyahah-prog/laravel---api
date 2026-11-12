<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Http\Resources\AssetResource;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    // Display all assets
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Assets retrieved successfully.',
            'data' => AssetResource::collection(Asset::all())->resolve()
        ], 200);
    }

    // Store a new asset
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|unique:assets,serial_number',
            'status' => 'required|string',
        ]);

        $asset = Asset::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Asset created successfully.',
            'data' => (new AssetResource($asset))->resolve()
        ], 201);
    }

    // Display one asset
    public function show(Asset $asset)
    {
        return response()->json([
            'success' => true,
            'message' => 'Asset retrieved successfully.',
            'data' => (new AssetResource($asset))->resolve()
        ], 200);
    }

    // Update an asset
    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'serial_number' => 'sometimes|required|string|unique:assets,serial_number,' . $asset->id,
            'status' => 'sometimes|required|string',
        ]);

        $asset->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Asset updated successfully.',
            'data' => (new AssetResource($asset->fresh()))->resolve()
        ], 200);
    }

    // Delete an asset
    public function destroy(Asset $asset)
    {
        $asset->delete();

        return response()->json([
            'success' => true,
            'message' => 'Asset deleted successfully.'
        ], 200);
    }
}
