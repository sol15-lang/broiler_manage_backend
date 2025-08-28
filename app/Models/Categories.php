<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    protected $fillable = ['category_type', 'name'];

    public function inventories()
    {
        return $this->hasMany(Inventories::class);
    }


    public function expenses()
    {
        return $this->hasMany(Expenses::class);
    }
}
