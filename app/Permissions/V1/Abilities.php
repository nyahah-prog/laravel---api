<?php

namespace App\Permissions\V1;

class Abilities
{
    public const ABILITIES = [
        'asset:create',
        'asset:own:create',
        'asset:update',
        'asset:own:update',
        'asset:replace',
        'asset:delete',
        'asset:own:delete',

        'user:view',
        'user:create',
        'user:update',
        'user:replace',
        'user:delete',
    ];
}
