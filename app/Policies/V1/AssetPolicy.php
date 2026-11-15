<?php

namespace App\Policies\V1;

use App\Models\Asset;
use App\Models\User;

class AssetPolicy
{
    // View all assets
    public function viewAny(User $user): bool
    {
        return true;
    }

    // View a specific asset
    public function view(User $user, Asset $asset): bool
    {
        return $user->isAdmin()
            || (bool) $user->is_manager
            || $asset->created_by == $user->id;
    }

    // Create an asset
    public function create(User $user): bool
    {
        return $user->tokenCan('asset:create')
            || $user->tokenCan('asset:own:create');
    }

    // Update an asset
    public function update(User $user, Asset $asset): bool
    {
        return $user->tokenCan('asset:update')
            || (
                $user->tokenCan('asset:own:update')
                && $asset->created_by == $user->id
            );
    }

    // Replace an asset
    public function replace(User $user, Asset $asset): bool
    {
        return $user->tokenCan('asset:replace');
    }

    // Delete an asset
    public function delete(User $user, Asset $asset): bool
    {
        return $user->tokenCan('asset:delete')
            || (
                $user->tokenCan('asset:own:delete')
                && $asset->created_by == $user->id
            );
    }
}
