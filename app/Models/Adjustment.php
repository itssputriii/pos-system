<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adjustment extends Model
{
    use HasFactory;

    protected $table = 'adjustments';
    protected $fillable = [
        'adjustment_number',
        'adjustment_date',
        'description',
        'total',
        'image',
        'warehouse_id',
    ];

    public function details()
    {
        return $this->hasMany(AdjustmentDetail::class, 'adjustment_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class); 
    }
}
