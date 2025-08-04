<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    protected $fillable = [
        'broiler_id',
        'date_of_sale',
        'number_of_birds_sold',
        'mean_weight',
        'cost_per_bird',
        'total_amount'
    ];
    protected $casts = [
        'mean_weight' => 'float',
        'cost_per_bird' => 'float',
        'total_amount' => 'float',
    ];
    public function broiler()
    {
        return $this->belongsTo(Broiler::class);
    }
}
