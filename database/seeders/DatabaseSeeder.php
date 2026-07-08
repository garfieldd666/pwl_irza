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
        // Urutan pemanggilan sangat penting!
        // User dan Category harus ada sebelum Card.
        // Card harus ada sebelum Transaction & Wishlist.
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            CardSeeder::class,        // Data dummy katalog kartu (baru)
            TransactionSeeder::class, // Data dummy penjualan 6 bulan terakhir (baru)
            WishlistSeeder::class,
        ]);
    }
}
