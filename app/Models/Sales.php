<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    protected $fillable = [
        'broiler_id',
        'date_of_sale',
        'number_of_birds_sold',
        'number_of_birds_per_crate',
        'total_weight',
        'mortality',
        'weight_of_mortality',
        'number_of_crates',
        'weight_of_crate',
        'weight_of_crates',
        'final_weight',
        'final_number_of_birds',
        'mean_weight',
        'cost_per_bird',
        'total_amount'
    ];
    protected $casts = [
        'total_weight' => 'float',
        'weight_of_mortality' => 'float',
        'weight_of_crate' => 'float',
        'weight_of_crates' => 'float',
        'final_weight' => 'float',
        'mean_weight' => 'float',
        'cost_per_bird' => 'float',
        'total_amount' => 'float',
        'number_of_birds_sold' => 'integer',
        'number_of_birds_per_crate' => 'integer',
        'mortality' => 'integer',
        'number_of_crates' => 'integer',
        'final_number_of_birds' => 'integer',
    ];
    public function broiler()
    {
        return $this->belongsTo(Broiler::class);
    }
}
