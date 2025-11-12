<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CustomerCategory;

class CustomerCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Umum', 'Member', 'VIP'];

        foreach ($categories as $category) {
            CustomerCategory::firstOrCreate(['name' => $category]);
        }
    }
}
