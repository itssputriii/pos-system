<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $fillable = [
        'product_code',
        'barcode',
        'name',
        'slug',
        'category_id',
        'description',
        'image',
        'status_active',
        'status_discount',
        'status_display',
        'note',
        'position',
        'reminder',
        'link',
        'expire_date',
        'sold',
        'base_unit_id',
        'base_stock',
    ];

    protected $casts = [
        'status_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

    public function adjustmentDetails()
    {
        return $this->hasMany(AdjustmentDetail::class);
    }

    public function stockOpnameDetails()
    {
        return $this->hasMany(StockOpnameDetail::class);
    }

    public function productUnits()
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'product_id');
    }
}
