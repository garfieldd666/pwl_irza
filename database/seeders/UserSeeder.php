<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // 2 akun pembeli dummy, dipakai juga oleh TransactionSeeder
        // supaya data penjualan tidak melulu atas nama admin.
        $buyers = [
            ['name' => 'Budi Santoso', 'email' => 'budi@mail.com'],
            ['name' => 'Siti Aminah', 'email' => 'siti@mail.com'],
        ];

        foreach ($buyers as $buyer) {
            User::updateOrCreate(
                ['email' => $buyer['email']],
                [
                    'name' => $buyer['name'],
                    'password' => Hash::make('user123'),
                    'role' => 'user',
                ]
            );
        }
    }
}
