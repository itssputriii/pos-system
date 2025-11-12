<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Cash;
use Carbon\Carbon;

class PurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = Supplier::all();
        $cashList = Cash::all();

        if ($suppliers->count() === 0 || $cashList->count() === 0) {
            $this->command->info("Please seed suppliers and cash first!");
            return;
        }

        $purchases = [
            [
                'purchase_number' => 'PUR-2025-001',
                'purchase_date'   => Carbon::now()->subDays(5),
                'status'          => 'completed',
                'type_payment'    => 'credit',
                'description'     => 'Pembelian snack Korea'
            ],
            [
                'purchase_number' => 'PUR-2025-002',
                'purchase_date'   => Carbon::now()->subDays(4),
                'status'          => 'pending',
                'type_payment'    => 'cash',
                'description'     => 'Pembelian minuman Korea'
            ],
            [
                'purchase_number' => 'PUR-2025-003',
                'purchase_date'   => Carbon::now()->subDays(3),
                'status'          => 'completed',
                'type_payment'    => 'cash',
                'description'     => 'Pembelian bahan masakan Jepang'
            ],
        ];
        
        foreach ($purchases as $purchaseData) {
            $supplier = $suppliers->random();
            $cash     = $cashList->random();
            $totalCost = rand(50000, 500000);

            Purchase::firstOrCreate(
                ['purchase_number' => $purchaseData['purchase_number']],
                [
                    'purchase_date' => $purchaseData['purchase_date'],
                    'supplier_id'   => $supplier->id,
                    'cash_id'       => $cash->id,
                    'total_cost'    => $totalCost,
                    'status'        => $purchaseData['status'],
                    'type_payment'  => $purchaseData['type_payment'],
                    'description'   => $purchaseData['description'],
                    'image'         => null
                ]
            );
        }

        $this->command->info("PurchaseSeeder finished safely!");
    }
}
