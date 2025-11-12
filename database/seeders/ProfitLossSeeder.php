<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProfitLoss;
use Carbon\Carbon;

class ProfitLossSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $data = [
            [
                'cash_id' => 1,
                'transaction_id' => null,
                'order_id' => 1,
                'purchase_id' => null,
                'date' => Carbon::now()->subDays(12),
                'category' => 'Sales',
                'amount' => 650000,
            ],
            [
                'cash_id' => 1,
                'transaction_id' => null,
                'order_id' => 2,
                'purchase_id' => null,
                'date' => Carbon::now()->subDays(8),
                'category' => 'Sales',
                'amount' => 450000,
            ],

            // ===== Purchase =====
            [
                'cash_id' => 2,
                'transaction_id' => null,
                'order_id' => null,
                'purchase_id' => 1,
                'date' => Carbon::now()->subDays(10),
                'category' => 'Purchase',
                'amount' => -220000,
            ],
            [
                'cash_id' => 2,
                'transaction_id' => null,
                'order_id' => null,
                'purchase_id' => 2,
                'date' => Carbon::now()->subDays(3),
                'category' => 'Purchase',
                'amount' => -180000,
            ],

            // ===== Transactions (lain-lain) =====
            [
                'cash_id' => 1,
                'transaction_id' => 3,
                'order_id' => null,
                'purchase_id' => null,
                'date' => Carbon::now()->subDays(5),
                'category' => 'Transaction',
                'amount' => 120000,
            ],
            [
                'cash_id' => 2,
                'transaction_id' => 4,
                'order_id' => null,
                'purchase_id' => null,
                'date' => Carbon::now()->subDays(2),
                'category' => 'Transaction',
                'amount' => -50000,
            ],

            // ===== Adjustments =====
            [
                'cash_id' => null,
                'transaction_id' => null,
                'order_id' => null,
                'purchase_id' => null,
                'date' => Carbon::now()->subDays(7),
                'category' => 'Adjustment',
                'amount' => -15000,
            ],

            // ===== Stock Opname =====
            [
                'cash_id' => null,
                'transaction_id' => null,
                'order_id' => null,
                'purchase_id' => null,
                'date' => Carbon::now()->subDays(1),
                'category' => 'Stock Opname',
                'amount' => 0,
            ],
        ];

        foreach ($data as $row) {
            ProfitLoss::create($row);
        }
    }
}
