<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farms extends Model
{

    public function users()
    {
        return $this->belongsToMany(User::class, 'farm_users')
            ->withPivot('role_id')
            ->withTimestamps()
            ->with(['pivotRole']); // eager load
    }

    public function broilers()
    {
        return $this->hasMany(Broiler::class);
    }

    public function locations()
    {
        return $this->belongsTo(Location::class);
    }
}
