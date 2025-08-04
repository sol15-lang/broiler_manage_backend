<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class daily_report extends Model
{
    protected $fillable = [
        'broiler_id',
        'report_date',
        'feedinventory_id',
        'feed_used',
        'medicine_inventory_id',
        'medicine_used',
        'mean_weight',
        'mortality',
        'current_number_of_birds'
    ];
    public function feedInventory()
    {
        return $this->belongsTo(FeedInventory::class);
    }
    public function medicineInventory()
    {
        return $this->belongsTo(MedicineInventory::class);
    }
    public function broiler()
    {
        return $this->belongsTo(Broiler::class);
    }
}
