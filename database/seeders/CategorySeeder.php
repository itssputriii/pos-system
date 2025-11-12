<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::firstOrCreate(
            ['slug' => 'minuman'],
            [
                'name' => 'Minuman',
                'description' => 'Kategori minuman segar',
                'image' => null,
                'position' => 1
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'makanan-ringan'],
            [
                'name' => 'Makanan Ringan',
                'description' => 'Kategori snack dan makanan ringan',
                'image' => null,
                'position' => 2
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'bahan-pokok'],
            [
                'name' => 'Bahan Pokok',
                'description' => 'Kategori bahan kebutuhan sehari-hari',
                'image' => null,
                'position' => 3
            ]   
        );
    }
}
