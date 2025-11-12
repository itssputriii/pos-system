<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LogHistory;
use App\Models\Transaction;
use App\Models\Purchase;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LogHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transactions = Transaction::all();
        foreach ($transactions as $transaction) {
            LogHistory::firstOrCreate(
                [
                    'table_name' => 'transactions',
                    'entity_id'  => $transaction->id,
                    'action'     => 'created',
                    'timestamp'  => $transaction->created_at,
                ],
                [
                    'user' => $transaction->user_id ?? 1,
                    'old_data' => null,
                    'new_data' => json_encode($transaction->toArray()),
                    'timestamp' => $transaction->created_at,
                ]
            );
        }

        $purchases = Purchase::all();
        foreach ($purchases as $purchase) {
            LogHistory::firstOrCreate(
                [
                    'table_name' => 'purchases',
                    'entity_id'  => $purchase->id,
                    'action'     => 'created',
                    'timestamp'  => $purchase->created_at,
                ],
                [
                    'user' => $purchase->user_id ?? 1,
                    'old_data' => null,
                    'new_data' => json_encode($purchase->toArray()),
                    'timestamp' => $purchase->created_at,
                ]
            );
        }

        $orders = Order::all();
        foreach ($orders as $order) {
            LogHistory::firstOrCreate(
                [
                    'table_name' => 'orders',
                    'entity_id'  => $order->id,
                    'action'     => 'created',
                    'timestamp'  => $order->created_at,
                ],
                [
                    'user' => $order->customer_id ?? 1,
                    'old_data' => null,
                    'new_data' => json_encode($order->toArray()),
                    'timestamp' => $order->created_at,
                ]
            );
        }
    }
}
