<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Transaction; 
use App\Models\TransactionCategory; 
use App\Models\Cash;
use Carbon\Carbon; 

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = TransactionCategory::all();
        $cashes     = Cash::all();

        if ($categories->count() === 0 || $cashes->count() === 0) {
            $this->command->info("Please seed Transaction Categories and Cash first!");
            return;
        }

        $transactions = [
            [
                'date' => Carbon::now()->subDays(5),
                'category_name' => 'Kas Masuk',
                'cash_name'     => 'Seoul Vault',
                'name'         => 'Penjualan Produk A',
                'amount'       => 500000,
                'description'  => 'Pendapatan penjualan produk A',
                'image'        => null
            ],
            [
                'date' => Carbon::now()->subDays(3),
                'category_name' => 'Kas Keluar',
                'cash_name'     => 'Tokyo Reserve',
                'name'         => 'Pembelian Bahan B',
                'amount'       => 200000,
                'description'  => 'Pengeluaran pembelian bahan B',
                'image'        => null
            ],
            [
                'date' => Carbon::now()->subDays(1),
                'category_name' => 'Kas Masuk',
                'cash_name'     => 'Osaka Treasury',
                'name'         => 'Pendapatan Jasa',
                'amount'       => 350000,
                'description'  => 'Pendapatan dari jasa layanan',
                'image'        => null
            ],
        ];

        foreach ($transactions as $data) {
            $category = $categories->where('name', $data['category_name'])->first();
            $cash     = $cashes->where('name', $data['cash_name'])->first();

            if (!$category || !$cash) continue;

            Transaction::firstOrCreate(
                [
                    'name' => $data['name'],
                    'date' => $data['date'],
                    'cash_id' => $cash->id
                ],
                [
                    'transaction_category_id' => $category->id,
                    'amount'       => $data['amount'],
                    'description'  => $data['description'],
                    'image'        => $data['image'],
                ]
            );
        }

        $this->command->info("TransactionSeeder finished safely!");
    }
}
