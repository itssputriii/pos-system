<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    use HasFactory;

    protected $table = 'stock_opnames';
    protected $fillable = [
        'opname_number',
        'opname_date',
        'warehouse_id',
        'description',
        'image'
    ];

    public function details()
    {
        return $this->hasMany(StockOpnameDetail::class, 'stock_opname_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}
