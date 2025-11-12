<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TransactionCategory;

class TransactionCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kas Masuk',
                'parent_type' => 'Masuk',
                'description' => 'Transaksi kas masuk seperti penjualan atau pemasukan lain'
            ],
            [
                'name' => 'Kas Keluar',
                'parent_type' => 'Keluar',
                'description' => 'Transaksi kas keluar seperti pembelian atau pengeluaran lain'
            ],
        ];

        foreach ($categories as $category) {
            TransactionCategory::firstOrCreate(
                ['name' => $category['name']], 
                $category
            );
        }
    }
}
