<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Adjustment;
use App\Models\AdjustmentDetail;
use App\Models\Product;

class AdjustmentDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adjustment1 = Adjustment::where('adjustment_number', 'ADJ-2025-001')->first();
        $adjustment2 = Adjustment::where('adjustment_number', 'ADJ-2025-002')->first();
        $adjustment3 = Adjustment::where('adjustment_number', 'ADJ-2025-003')->first();
        $adjustment4 = Adjustment::where('adjustment_number', 'ADJ-2025-004')->first();

        $kimchi  = Product::where('name', 'Kimchi')->first();
        $sushi   = Product::where('name', 'Sushi')->first();
        $bulgogi = Product::where('name', 'Bulgogi')->first();
        $ramen   = Product::where('name', 'Ramen')->first();

        $details = [
            [
                'adjustment_id' => $adjustment1->id,
                'product_id'    => $kimchi->id,
                'name'          => $kimchi->name,
                'product_code'  => $kimchi->product_code,
                'quantity'      => 5,
                'reason'        => 'Penambahan stok setelah audit gudang'
            ],
            [
                'adjustment_id' => $adjustment2->id,
                'product_id'    => $sushi->id,
                'name'          => $sushi->name,
                'product_code'  => $sushi->product_code,
                'quantity'      => -2,
                'reason'        => 'Pengurangan stok agar sesuai hasil pengecekan'
            ],
            [
                'adjustment_id' => $adjustment3->id,
                'product_id'    => $bulgogi->id,
                'name'          => $bulgogi->name,
                'product_code'  => $bulgogi->product_code,
                'quantity'      => 10,
                'reason'        => 'Penambahan stok karena restock'
            ],
            [
                'adjustment_id' => $adjustment4->id,
                'product_id'    => $ramen->id,
                'name'          => $ramen->name,
                'product_code'  => $ramen->product_code,
                'quantity'      => -3,
                'reason'        => 'Pengurangan stok setelah audit gudang'
            ],
        ];

        foreach ($details as $data) {
            AdjustmentDetail::firstOrCreate(
                [
                    'adjustment_id' => $data['adjustment_id'],
                    'product_id'    => $data['product_id'],
                ],
                $data
            );
        }
    }
}
