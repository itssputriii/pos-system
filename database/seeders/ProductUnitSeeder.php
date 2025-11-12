<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Unit;
use App\Models\ProductUnit;

class ProductUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pcs = Unit::firstOrCreate(['name' => 'pcs']);

        $products = Product::all();

        foreach ($products as $product) {
            ProductUnit::firstOrCreate(
                [
                    'product_id' => $product->id,
                    'unit_id' => $pcs->id,
                ],
                [
                    'conversion_factor' => 1,
                    'purchase_price' => 10000,  
                    'cost_price' => 11000,      
                    'price_before_discount' => 15000, 
                    'is_base' => true,
                    'note' => 'Unit dasar PCS',
                ]
            );

            $box = Unit::firstOrCreate(['name' => 'box']);
            ProductUnit::firstOrCreate(
                [
                    'product_id' => $product->id,
                    'unit_id' => $box->id,
                ],
                [
                    'conversion_factor' => 12,
                    'purchase_price' => 120000,
                    'cost_price' => 132000,
                    'price_before_discount' => 180000,
                    'is_base' => false,
                    'note' => '1 box isi 12 pcs',
                ]
            );
        }
    }
}
