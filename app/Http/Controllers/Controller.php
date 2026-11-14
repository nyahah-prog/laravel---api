<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;

abstract class Controller
{
    /**
     * Check if the authenticated user is allowed
     * to perform an action.
     */
    protected function isAble(string $ability, mixed $model): bool
    {
        return Gate::allows($ability, $model);
    }
}
