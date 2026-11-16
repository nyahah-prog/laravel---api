<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_manager'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_manager' => 'boolean',
        ];
    }

    // JWT Authentication
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }

    // Check Token Abilities
    public function tokenCan(string $ability): bool
    {
        $abilities = auth('api')->payload()->get('abilities') ?? [];

        return in_array($ability, $abilities, true);
    }

    // Asset Relationships
    public function assignedAssets()
    {
        return $this->hasMany(Asset::class, 'assigned_to');
    }

    public function assets()
    {
        return $this->assignedAssets();
    }

    public function createdAssets()
    {
        return $this->hasMany(Asset::class, 'created_by');
    }

    // Check Admin Role
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
