<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Purchase; 
use App\Models\Product; 
use App\Models\PurchaseItem; 

class PurchaseItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $purchases = Purchase::all();
        $products  = Product::all();

        if ($purchases->count() === 0 || $products->count() === 0) {
            $this->command->info("Please seed purchases and products first!");
            return;
        }

        $purchaseItems = [
            [
                'purchase_number' => 'PUR-2025-001',
                'items' => [
                    ['product_name' => 'Kimchi', 'quantity' => 2, 'purchase_price' => 15000],
                    ['product_name' => 'Bulgogi', 'quantity' => 3, 'purchase_price' => 12000],
                ]
            ],
            [
                'purchase_number' => 'PUR-2025-002',
                'items' => [
                    ['product_name' => 'Bulgogi', 'quantity' => 1, 'purchase_price' => 20000],
                    ['product_name' => 'Kimchi', 'quantity' => 2, 'purchase_price' => 18000],
                ]
            ],
            [
                'purchase_number' => 'PUR-2025-003',
                'items' => [
                    ['product_name' => 'Sushi', 'quantity' => 1, 'purchase_price' => 50000],
                    ['product_name' => 'Ramen Instan', 'quantity' => 2, 'purchase_price' => 35000],
                ]
            ],
        ];

        foreach ($purchaseItems as $purchaseData) {
            $purchase = $purchases->where('purchase_number', $purchaseData['purchase_number'])->first();

            if (!$purchase) continue;

            foreach ($purchaseData['items'] as $itemData) {
                $product = $products->where('name', $itemData['product_name'])->first();
                if (!$product) continue;

                PurchaseItem::firstOrCreate(
                    [
                        'purchase_id' => $purchase->id,
                        'product_id'  => $product->id
                    ],
                    [
                        'quantity'       => $itemData['quantity'],
                        'purchase_price' => $itemData['purchase_price'],
                        'total_price'    => $itemData['quantity'] * $itemData['purchase_price']
                    ]
                );
            }
        }

        $this->command->info("PurchaseItemSeeder finished safely!");
    }
}
