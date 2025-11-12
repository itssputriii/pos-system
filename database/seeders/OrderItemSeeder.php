<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\Product;

class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $orders   = Order::all();
        $products = Product::all();

        if ($orders->count() === 0 || $products->count() === 0) {
            $this->command->info('Seeder membutuhkan minimal 1 Order dan 1 Product.');
            return;
        }

        foreach ($orders as $order) {
            $randomProducts = $products->random(rand(1, 3));

            foreach ($randomProducts as $product) {
                $quantity    = rand(1, 5);
                $orderPrice  = rand(10_000, 100_000);
                $totalPrice  = $quantity * $orderPrice;

                OrderItem::create([
                    'order_id'    => $order->id,
                    'product_id'  => $product->id,
                    'quantity'    => $quantity,
                    'order_price' => $orderPrice,
                    'total_price' => $totalPrice,
                ]);
            }
        }    
    }
}
