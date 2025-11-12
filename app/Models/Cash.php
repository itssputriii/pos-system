<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cash extends Model
{
    use HasFactory;

    protected $table = 'cash';
    protected $fillable = [
        'name',
        'amount',
    ];

    public function orders() 
    { 
        return $this->hasMany(Order::class); 
    }

    public function purchases() 
    { 
        return $this->hasMany(Purchase::class); 
    }

    public function transactions() 
    { 
        return $this->hasMany(Transaction::class); 
    }

    public function profitLosses()
    {
        return $this->hasMany(ProfitLoss::class);
    }

}
