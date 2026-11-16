
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AssetController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserAssetController;

// API Response
Route::get('/response', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is working successfully!',
        'data' => [
            'system' => 'Asset Management System',
            'version' => '1.0',
            'status' => 'active'
        ]
    ], 200);
});

// API Version 1
Route::prefix('v1')->group(function () {

    // Public Authentication Routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected Authentication Routes
    Route::middleware('auth:api')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // Asset Routes
        Route::apiResource('assets', AssetController::class)
            ->except(['update']);

        // PUT - Replace the entire asset
        Route::put('/assets/{asset}', [AssetController::class, 'replace']);

        // PATCH - Update selected asset fields
        Route::patch('/assets/{asset}', [AssetController::class, 'update']);

        // Nested User Asset Routes
        Route::apiResource('users.assets', UserAssetController::class)
            ->only(['index', 'store', 'destroy'])
            ->scoped();

        // PUT - Replace user asset
        Route::put('/users/{user}/assets/{asset}', [
            UserAssetController::class,
            'replace'
        ])->scopeBindings();

        // PATCH - Update user asset
        Route::patch('/users/{user}/assets/{asset}', [
            UserAssetController::class,
            'update'
        ])->scopeBindings();
    });
});

// Authenticated User (Existing Sanctum Route)
Route::get('/user', function (Request $request) {
    return response()->json([
        'success' => true,
        'message' => 'User retrieved successfully.',
        'data' => $request->user()
    ]);
})->middleware('auth:sanctum');
