<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
    protected $fillable = [
        'broiler_id',
        'report_date',
        'mean_weight',
        'mortality',
        'feed_category_id',
        'feed_quantity_used',
        'medicine_category_id',
        'medicine_quantity_used',
        'notes',
    ];
    protected $casts = [
        'mean_weight' => 'decimal:2',
        'mortality' => 'integer',
        'feed_quantity_used' => 'decimal:2',
        'medicine_quantity_used' => 'decimal:2',
        'report_date' => 'date',
    ];

    public function broiler()
    {
        return $this->belongsTo(Broiler::class);
    }

    public function feedCategory()
    {
        return $this->belongsTo(Categories::class, 'feed_category_id');
    }

    public function medicineCategory()
    {
        return $this->belongsTo(Categories::class, 'medicine_category_id');
    }
}
