<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Broiler extends Model
{
    protected $fillable = [
        'farm_id',
        'batch_name',
        'quantity',
        'arrival_date',
        'age_in_days',
        'status',
        'total_sales'
    ];

    protected $casts = [
        'total_sales' => 'float',
    ];

    public function sales()
    {
        return $this->hasMany(Sales::class);
    }
     public function dailyReports()
    {
        return $this->hasMany(daily_report::class);
    }
    

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }
}
