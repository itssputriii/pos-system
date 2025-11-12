<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $table = 'purchases';
    protected $fillable = [
        'purchase_date', 
        'purchase_number', 
        'supplier_id', 
        'cash_id',
        'total_cost', 
        'status', 
        'image', 
        'description', 
        'type_payment'
    ];

    protected $casts = [
        'purchase_date' => 'datetime',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function cash()
    {
        return $this->belongsTo(Cash::class);
    }

    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }


    public function profitLosses()
    {
        return $this->hasMany(ProfitLoss::class);
    }

}
