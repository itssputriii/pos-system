<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\CustomerCategory;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $umum   = CustomerCategory::firstOrCreate(['name' => 'Umum']);
        $member = CustomerCategory::firstOrCreate(['name' => 'Member']);
        $vip    = CustomerCategory::firstOrCreate(['name' => 'VIP']);

        $customers = [
            [
                'name' => 'Choi Seungcheol',
                'email' => 'cheol@example.com',
                'phone' => '081234567890',
                'customer_category_id' => $umum->id,
            ],
            [
                'name' => 'Yoon Jeonghan',
                'email' => 'jeonghan@example.com',
                'phone' => '082112223333',
                'customer_category_id' => $member->id,
            ],
            [
                'name' => 'Hansol Vernon Chwe',
                'email' => 'vernon@example.com',
                'phone' => '083344455566',
                'customer_category_id' => $vip->id,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::firstOrCreate(
                ['email' => $customer['email']], 
                $customer
            );
        }
    }
}
