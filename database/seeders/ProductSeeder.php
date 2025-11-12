<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $korea = Category::firstOrCreate(
            ['name' => 'Korea'],
            ['slug' => 'korea', 'description' => 'Makanan khas Korea', 'position' => 1, 'image' => null]
        );

        $jepang = Category::firstOrCreate(
            ['name' => 'Jepang'],
            ['slug' => 'jepang', 'description' => 'Makanan khas Jepang', 'position' => 2, 'image' => null]
        );

        $pcs = Unit::firstOrCreate(['name' => 'pcs']);

        Product::firstOrCreate(
            ['slug' => Str::slug('Kimchi')],
            [
                'product_code' => 'KR001',
                'barcode' => '8801234000010',
                'name' => 'Kimchi',
                'category_id' => $korea->id,
                'description' => 'Kimchi khas Korea, pedas dan fermentasi',
                'image' => null,
                'status_active' => true,
                'status_discount' => false,
                'status_display' => true,
                'note' => 'Simpan di kulkas',
                'position' => 1,
                'reminder' => 10,
                'link' => null,
                'expire_date' => '2025-12-31',
                'sold' => 0,
                'base_unit_id' => $pcs->id,
                'base_stock' => 50,
            ]
        );

        Product::firstOrCreate(
            ['slug' => Str::slug('Bulgogi')],
            [
                'product_code' => 'KR002',
                'barcode' => '8801234000027',
                'name' => 'Bulgogi',
                'category_id' => $korea->id,
                'description' => 'Daging sapi bulgogi ala Korea',
                'image' => null,
                'status_active' => true,
                'status_discount' => false,
                'status_display' => true,
                'note' => 'Masak sebelum dikonsumsi',
                'position' => 2,
                'reminder' => 20,
                'link' => null,
                'expire_date' => '2025-12-31',
                'sold' => 0,
                'base_unit_id' => $pcs->id,
                'base_stock' => 30,
            ]
        );

        Product::firstOrCreate(
            ['slug' => Str::slug('Sushi')],
            [
                'product_code' => 'JP001',
                'barcode' => '8802234000010',
                'name' => 'Sushi',
                'category_id' => $jepang->id,
                'description' => 'Sushi khas Jepang, segar dan lezat',
                'image' => null,
                'status_active' => true,
                'status_discount' => false,
                'status_display' => true,
                'note' => 'Konsumsi segera',
                'position' => 1,
                'reminder' => 15,
                'link' => null,
                'expire_date' => '2025-12-31',
                'sold' => 0,
                'base_unit_id' => $pcs->id,
                'base_stock' => 40,
            ]
        );

        Product::firstOrCreate(
            ['slug' => Str::slug('Ramen Instan')],
            [
                'product_code' => 'JP002',
                'barcode' => '8802234000027',
                'name' => 'Ramen Instan',
                'category_id' => $jepang->id,
                'description' => 'Mie instan rasa Jepang',
                'image' => null,
                'status_active' => true,
                'status_discount' => true,
                'status_display' => true,
                'note' => 'Masak sebelum dikonsumsi',
                'position' => 2,
                'reminder' => 25,
                'link' => null,
                'expire_date' => '2025-12-31',
                'sold' => 0,
                'base_unit_id' => $pcs->id,
                'base_stock' => 60,
            ]
        );
    }
}
