<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\StockOpname;
use App\Models\Warehouse;
use Carbon\Carbon;

class StockOpnameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gudangUtama = Warehouse::firstOrCreate(['name' => 'Gudang Utama']);

        $opnames = [
            [
                'opname_number' => 'OPN-2025-001',
                'opname_date'   => Carbon::now()->subDays(10),
                'description'   => 'Pengecekan awal bulan untuk produk Korea (Kimchi & Bulgogi) di gudang utama',
                'image'         => null,
                'warehouse_id'  => $gudangUtama->id
            ],
            [
                'opname_number' => 'OPN-2025-002',
                'opname_date'   => Carbon::now()->subDays(5),
                'description'   => 'Stok opname rutin produk Jepang (Sushi & Ramen) setelah restock',
                'image'         => null,
                'warehouse_id'  => $gudangUtama->id
            ],
            [
                'opname_number' => 'OPN-2025-003',
                'opname_date'   => Carbon::now(),
                'description'   => 'Stock opname produk Korea & Jepang akhir bulan',
                'image'         => null,
                'warehouse_id'  => $gudangUtama->id
            ],
        ];

        foreach ($opnames as $data) {
            StockOpname::firstOrCreate(
                ['opname_number' => $data['opname_number']],
                $data
            );
        }
    }
}
