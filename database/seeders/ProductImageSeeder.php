<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductImage;
use App\Models\Product;

class ProductImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $product = Product::first();

        if ($product) {
            ProductImage::firstOrCreate([
                'product_id' => $product->id,
            ], [
                'image' => 'products/no-image.png', 
                'description' => 'Default product image',
                'sort_order' => 1,
            ]);
        }
    }
}
