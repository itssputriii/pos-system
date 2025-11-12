<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cash;

class CashSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cashList = [
            ['name' => 'Seoul Vault', 'amount' => 10000000],
            ['name' => 'Tokyo Reserve', 'amount' => 5000000],
            ['name' => 'Osaka Treasury', 'amount' => 3000000],
        ];

        foreach ($cashList as $cash) {
            Cash::firstOrCreate(['name' => $cash['name']], $cash);
        }
    }
}
