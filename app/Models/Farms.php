<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farms extends Model
{
    /**
     * Relationship: A farm has many users
     */
    public function users()
    {
        return $this->hasMany(User::class);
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
