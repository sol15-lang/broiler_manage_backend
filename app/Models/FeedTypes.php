<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedTypes extends Model
{
    public function inventories()
    {
        return $this->hasMany(FeedInventory::class);
    }
}
