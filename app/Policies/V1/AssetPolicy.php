<?php

namespace App\Policies\V1;

use App\Models\Asset;
use App\Models\User;

class AssetPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Asset $asset): bool
    {
        return $user->isAdmin()
            || $asset->created_by == $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Asset $asset): bool
    {
        return $user->isAdmin()
            || $asset->created_by == $user->id;
    }

    public function delete(User $user, Asset $asset): bool
    {
        return $user->isAdmin();
    }
}
