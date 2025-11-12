<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Adjustment;
use App\Models\Product;
use App\Models\Warehouse;
use Carbon\Carbon;

class AdjustmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warehouse = Warehouse::where('name', 'Gudang Utama')->first();
        
        $kimchi  = Product::where('name', 'Kimchi')->first();
        $sushi   = Product::where('name', 'Sushi')->first();
        $bulgogi = Product::where('name', 'Bulgogi')->first();
        $ramen   = Product::where('name', 'Ramen')->first();

        $adjustments = [
            [ 
                'adjustment_number' => 'ADJ-2025-001', 
                'adjustment_date'   => Carbon::now()->subDays(7), 
                'description'       => "Penyesuaian stok untuk produk {$kimchi->name} setelah audit gudang", 
                'total'             => 150000, 
                'image'             => null,
                'warehouse_id'      => $warehouse->id
            ],
            [ 
                'adjustment_number' => 'ADJ-2025-002', 
                'adjustment_date'   => Carbon::now()->subDays(6), 
                'description'       => "Koreksi jumlah stok {$sushi->name} agar sesuai hasil pengecekan", 
                'total'             => -50000, 
                'image'             => null,
                'warehouse_id'      => $warehouse->id
            ],
            [ 
                'adjustment_number' => 'ADJ-2025-003', 
                'adjustment_date'   => Carbon::now()->subDays(3), 
                'description'       => "Penambahan stok untuk produk {$bulgogi->name} karena restock", 
                'total'             => 200000, 
                'image'             => null,
                'warehouse_id'      => $warehouse->id
            ],
            [ 
                'adjustment_number' => 'ADJ-2025-004', 
                'adjustment_date'   => Carbon::now(), 
                'description'       => "Koreksi stok {$ramen->name} setelah audit gudang", 
                'total'             => -30000, 
                'image'             => null,
                'warehouse_id'      => $warehouse->id
            ],
        ];

        foreach ($adjustments as $data) {
            Adjustment::firstOrCreate(
                ['adjustment_number' => $data['adjustment_number']],
                $data
            );
        }
    }
}
