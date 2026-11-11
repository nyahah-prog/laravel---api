<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Http\Resources\AssetResource;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        return AssetResource::collection(Asset::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|unique:assets',
            'status' => 'required|string',
        ]);

        $asset = Asset::create($validated);

        return new AssetResource($asset);
    }

    public function show(Asset $asset)
    {
        return new AssetResource($asset);
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'serial_number' => 'sometimes|required|string|unique:assets,serial_number,' . $asset->id,
            'status' => 'sometimes|required|string',
        ]);

        $asset->update($validated);

        return new AssetResource($asset);
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return response()->json([
            'message' => 'Asset successfully deleted'
        ], 200);
    }
}