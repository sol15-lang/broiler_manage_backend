<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class equipment_inventory extends Model
{
    protected $fillable = [
        'equipment_type_id',
        'status',
        'quantity',
        'unit_price',
        'total_amount'
    ];
    public function equipmentType()
    {
        return $this->belongsTo(equipment_types::class);
    }
}
