<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CardSeeder extends Seeder
{
    /**
     * Data dummy katalog kartu Pokemon. Sebelumnya tidak ada seeder untuk ini sama
     * sekali, jadi tabel pokemon_cards selalu kosong dan katalog tidak pernah tampil.
     */
    public function run(): void
    {
        $categoryId = fn (string $name) => Category::where('name', $name)->value('id');

        $cards = [
            ['name' => 'Charizard', 'kategori' => 'Fire', 'psa' => 10, 'price' => 4500000, 'image' => 'https://images.pokemontcg.io/base1/4.png'],
            ['name' => 'Blastoise', 'kategori' => 'Water', 'psa' => 9, 'price' => 3200000, 'image' => 'https://images.pokemontcg.io/base1/2.png'],
            ['name' => 'Venusaur', 'kategori' => 'Grass', 'psa' => 9, 'price' => 2800000, 'image' => 'https://images.pokemontcg.io/base1/15.png'],
            ['name' => 'Pikachu', 'kategori' => 'Electric', 'psa' => 10, 'price' => 1500000, 'image' => 'https://images.pokemontcg.io/base1/58.png'],
            ['name' => 'Alakazam', 'kategori' => 'Psychic', 'psa' => 8, 'price' => 900000, 'image' => 'https://images.pokemontcg.io/base1/1.png'],
            ['name' => 'Machamp', 'kategori' => 'Fighting', 'psa' => 7, 'price' => 650000, 'image' => 'https://images.pokemontcg.io/base1/8.png'],
            ['name' => 'Gyarados', 'kategori' => 'Water', 'psa' => 9, 'price' => 1200000, 'image' => 'https://images.pokemontcg.io/base1/6.png'],
            ['name' => 'Zapdos', 'kategori' => 'Electric', 'psa' => 8, 'price' => 1100000, 'image' => 'https://images.pokemontcg.io/base1/16.png'],
            ['name' => 'Mewtwo', 'kategori' => 'Psychic', 'psa' => 10, 'price' => 5200000, 'image' => 'https://images.pokemontcg.io/base1/10.png'],
            ['name' => 'Nidoking', 'kategori' => 'Poison', 'psa' => 7, 'price' => 550000, 'image' => 'https://images.pokemontcg.io/base1/11.png'],
            ['name' => 'Ninetales', 'kategori' => 'Fire', 'psa' => 8, 'price' => 780000, 'image' => 'https://images.pokemontcg.io/base1/12.png'],
            ['name' => 'Poliwrath', 'kategori' => 'Water', 'psa' => 6, 'price' => 400000, 'image' => 'https://images.pokemontcg.io/base1/13.png'],
            ['name' => 'Beedrill', 'kategori' => 'Bug', 'psa' => 6, 'price' => 320000, 'image' => 'https://images.pokemontcg.io/base1/17.png'],
            ['name' => 'Dragonair', 'kategori' => 'Dragon', 'psa' => 9, 'price' => 1900000, 'image' => 'https://images.pokemontcg.io/base1/18.png'],
            ['name' => 'Dugtrio', 'kategori' => 'Ground', 'psa' => 7, 'price' => 420000, 'image' => 'https://images.pokemontcg.io/base1/20.png'],
            ['name' => 'Farfetchd', 'kategori' => 'Flying', 'psa' => 6, 'price' => 280000, 'image' => 'https://images.pokemontcg.io/base1/21.png'],
            ['name' => 'Kadabra', 'kategori' => 'Psychic', 'psa' => 7, 'price' => 350000, 'image' => 'https://images.pokemontcg.io/base1/24.png'],
            ['name' => 'Magneton', 'kategori' => 'Electric', 'psa' => 8, 'price' => 600000, 'image' => 'https://images.pokemontcg.io/base1/9.png'],
            ['name' => 'Clefairy', 'kategori' => 'Fairy', 'psa' => 9, 'price' => 980000, 'image' => 'https://images.pokemontcg.io/base1/5.png'],
            ['name' => 'Gengar', 'kategori' => 'Ghost', 'psa' => 10, 'price' => 3800000, 'image' => 'https://images.pokemontcg.io/base1/7.png'],
        ];

        foreach ($cards as $c) {
            $catId = $categoryId($c['kategori']);

            if (!$catId) {
                continue; // lewati kalau kategori tidak ditemukan (harusnya tidak terjadi kalau CategorySeeder sudah jalan)
            }

            Card::updateOrCreate(
                ['name' => $c['name']],
                [
                    'category_id' => $catId,
                    'psa' => $c['psa'],
                    'price' => $c['price'],
                    'image' => $c['image'],
                ]
            );
        }
    }
}
