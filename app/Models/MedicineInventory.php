<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineInventory extends Model
{
     protected $fillable = [
        'equipment_type_id',
        'name',
        'quantity',
        'unit_price',
        'total_amount'
    ];
    public function medicineType()
    {
        return $this->belongsTo(MedicineTypes::class);
    }
}
