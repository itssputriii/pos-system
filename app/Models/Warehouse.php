<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $table = 'warehouses';
    protected $fillable = [
        'name',
        'location',
        'description',
    ];

    public function adjustments()
    {
        return $this->hasMany(Adjustment::class);
    }

    public function stockOpnames()
    {   
        return $this->hasMany(StockOpname::class);
    }
}
