<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farm extends Model
{

    public function users()
    {
        return
            $this->belongsToMany(User::class)
            ->withPivot('role_id')
            ->withTimestamps();
    }
    public function broilers()
    {
        return $this->hasMany(Broiler::class);
    }
}
