<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            'Amora',
            'Amora Teen',
            'Azzura',
            'Mecca Kid',
            'Mecca Moms',
            // 'Ulima',
            'Sabrina',
            'Kiana Kid',
            'Kiana Teen',
            'Lubna',
            'Jameela',
            'Yukki',
            'Gamis'
        ];

        foreach ($products as $name) {
            Product::create(['name' => $name]);
        }
    }
}
