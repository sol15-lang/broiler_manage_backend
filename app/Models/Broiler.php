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

    public function farm()
    {
        return $this->belongsTo(Farms::class);
    }
    public function expenses()
    {
        return $this->hasMany(Expenses::class);
    }
    public function dailyReports()
    {
        return $this->hasMany(DailyReport::class);
    }
    public function inventories()
{
    return $this->hasMany(Inventories::class);
}

}
