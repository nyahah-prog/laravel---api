<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Http\Resources\AssetResource;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    // 1. GET: Kunin ang listahan ng lahat ng assets
    public function index()
    {
        return AssetResource::collection(Asset::all());
    }

    // 2. POST: Magdagdag ng bagong asset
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

    // 3. GET: Kunin ang detalye ng iisang asset
    public function show(Asset $asset)
    {
        return new AssetResource($asset);
    }

    // 4. PUT/PATCH: I-update ang existing asset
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

    // 5. DELETE: Burahin ang asset
    public function destroy(Asset $asset)
    {
        $asset->delete();

        return response()->json([
            'message' => 'Asset successfully deleted'
        ], 200);
    }
}