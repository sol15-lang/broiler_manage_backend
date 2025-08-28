<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expenses extends Model
{
    protected $fillable = [
        'broiler_id',
        'category_id',
        'amount',
        'quantity',
        'unit',
        'expense_date',
        'notes'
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
