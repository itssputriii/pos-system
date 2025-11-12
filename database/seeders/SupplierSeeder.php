<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'K-Store',
                'email' => 'kstore@supplier.com',
                'phone' => '081234567890',
                'address' => 'Seoul, Korea'
            ],
            [
                'name' => 'J-Mart',
                'email' => 'jmart@supplier.com',
                'phone' => '082345678901',
                'address' => 'Tokyo, Japan'
            ],
            [
                'name' => 'Asia Wholesale',
                'email' => 'asia@supplier.com',
                'phone' => '083456789012',
                'address' => 'Busan, Korea'
            ]
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(['email' => $supplier['email']], $supplier);
        }
    }
}
