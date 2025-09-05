<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role_id',
        'farm_id', // keep if users table has a farm_id column
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relationship: User belongs to a single role
     */
    public function role()
    {
        return $this->belongsTo(Roles::class);
    }

    /**
     * Relationship: User belongs to a single farm (optional)
     */
    public function farms()
    {
        return $this->belongsToMany(Farms::class, 'farm_users')
            ->withPivot('role_id')
            ->withTimestamps();
    }

    /**
     * Role helpers
     */
    public function isAdmin(): bool
    {
        return $this->role && $this->role->id === 1;
    }

    public function isOwner(): bool
    {
        return $this->role && $this->role->id === 2;
    }

    public function isManager(): bool
    {
        return $this->role && $this->role->id === 3;
    }

    /**
     * Ability mapping
     */
    public function abilities()
    {
        return [
            'admin'   => $this->isAdmin(),
            'owner'   => $this->isOwner(),
            'manager' => $this->isManager(),
        ];
    }
}
