<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
   use HasFactory;
   
   protected $table = 'transactions';
   protected $fillable = [
        'date',
        'transaction_category_id',
        'cash_id',
        'name',
        'amount',
        'description',
        'image'
    ];

    public function category()
    {
        return $this->belongsTo(TransactionCategory::class, 'transaction_category_id');
    }

    public function cash()
    {
        return $this->belongsTo(Cash::class, 'cash_id');
    }

    public function profitLosses()
    {
        return $this->hasMany(ProfitLoss::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

}
