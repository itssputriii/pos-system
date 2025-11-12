<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Jeon Wonwoo',
                'username' => 'wonwoo',
                'email' => 'wonuu@coba.com',
                'password' => Hash::make('example123'),
                'status' => 'active',
                'status_display' => 'online',
                'role' => 'admin',
            ],
            [
                'name' => 'Kim Mingyu',
                'username' => 'mingyu',
                'email' => 'kimming@coba.com',
                'password' => Hash::make('kimming123'),
                'status' => 'active',
                'status_display' => 'online',
                'role' => 'kasir',
            ],
            [
                'name' => 'Gudang Utama',
                'username' => 'gudangutama',
                'email' => 'gudangutama@coba.com',
                'password' => Hash::make('example321'),
                'status' => 'active',
                'status_display' => 'online',
                'role' => 'gudang',
            ],
        ];

        foreach ($users as $data) {
            // Buat user jika belum ada
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'username' => $data['username'],
                    'password' => $data['password'],
                    'status' => $data['status'],
                    'status_display' => $data['status_display'],
                ]
            );

            // Assign role Spatie
            if (! $user->hasRole($data['role'])) {
                $user->assignRole($data['role']);
            }
        }
    }
}
