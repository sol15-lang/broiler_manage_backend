<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farms extends Model
{
     protected $fillable = [
        'name',
        'location_id',
    ];
    /**
     * Relationship: A farm has many users
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'farm_users')
            ->withPivot('role_id')
            ->withTimestamps();
    }

    /**
     * Relationship: A farm has many broilers
     */
    public function broilers()
    {
        return $this->hasMany(Broiler::class);
    }

    /**
     * Relationship: A farm belongs to a location
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
