<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            UnitSeeder::class,
            ProductSeeder::class,
            ProductImageSeeder::class,
            ProductUnitSeeder::class,
            CustomerCategorySeeder::class,
            CustomerSeeder::class,
            SupplierSeeder::class,
            CashSeeder::class,
            TransactionCategorySeeder::class,
            OrderSeeder::class,
            OrderItemSeeder::class,
            PurchaseSeeder::class,
            PurchaseItemSeeder::class,
            TransactionSeeder::class,
            WarehouseSeeder::class,
            AdjustmentSeeder::class,
            AdjustmentDetailSeeder::class,
            StockOpnameSeeder::class,
            StockOpnameDetailSeeder::class,
            ProfileSeeder::class,
            SocialMediaSeeder::class,
            ProfitLossSeeder::class,
            LogHistorySeeder::class,
        ]);

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
