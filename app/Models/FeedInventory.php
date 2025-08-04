<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedinventory extends Model
{
      protected $fillable = [
        'feed_type_id',
        'quantity',
        'unit_cost',
        'total_amount'
    ];
     public function feedType()
    {
        return $this->belongsTo(FeedTypes::class);
    }
}
