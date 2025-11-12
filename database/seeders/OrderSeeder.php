<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Cash;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = Customer::all();
        $cashes = Cash::all();

        if ($customers->count() === 0 || $cashes->count() === 0) {
            $this->command->info('Seeder membutuhkan minimal 1 Customer dan 1 Cash.');
            return;
        }

        foreach (range(1, 5) as $i) { 
            $customer = $customers->random();
            $cash = $cashes->random();

            Order::create([
                'order_date' => now()->subDays(rand(0, 10)),
                'order_number' => 'ORD-' . strtoupper(Str::random(6)),
                'customer_id' => $customer->id,
                'cash_id' => $cash->id,
                'total_cost_before' => rand(50000, 200000),
                'percent_discount' => rand(0, 10),
                'amount_discount' => rand(0, 20000),
                'input_payment' => rand(50000, 200000),
                'return_payment' => rand(0, 5000),
                'total_cost' => rand(50000, 200000),
                'status' => 'paid',
                'image' => null,
                'description' => 'Transaksi penjualan dummy',
                'type_payment' => 'cash',
            ]);
        }
    }
}
