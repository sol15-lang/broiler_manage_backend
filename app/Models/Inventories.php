<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventories extends Model
{
    protected $fillable = [
        'category_id',
        'quantity',
        'unit'
    ];
    protected $casts = [
        'quantity' => 'decimal:2',
    ];

    public function broiler()
    {
        return $this->belongsTo(Broiler::class);
    }
    public function category()
    {
        return $this->belongsTo(Categories::class);
    }
}
