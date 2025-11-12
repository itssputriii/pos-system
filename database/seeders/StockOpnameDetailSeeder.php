<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\Product;

class StockOpnameDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $opnames = StockOpname::all();
        $products = Product::all();

        foreach ($opnames as $opname) {
            foreach ($products as $product) {
                $systemStock = $product->base_stock ?? 0;
                $physicalStock = $systemStock + rand(-5, 5); 
                $difference = $physicalStock - $systemStock;

                StockOpnameDetail::firstOrCreate(
                    [
                        'stock_opname_id' => $opname->id,
                        'product_id'      => $product->id,
                    ],
                    [
                        'system_stock'     => $systemStock,
                        'physical_stock'   => $physicalStock,
                        'difference'       => $difference,
                        'description_detail' => $difference === 0 
                            ? 'Stok sesuai sistem' 
                            : 'Selisih hasil pengecekan fisik',
                    ]
                );
            }
        }
    }
}
