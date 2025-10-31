<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'role' => 'admin',
        ]);
        User::factory()->create([
            'name' => 'Owner',
            'email' => 'owner@gmail.com',
            'role' => 'owner',
        ]);
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'owner',
        ]);
        $this->call([
            // ProductSeeder::class,
            // VariantSeeder::class,
            // SizeSeeder::class,
            // ProductVariantSeeder::class,
            // VariantSizeSeeder::class,
            ExpenseCategorySeeder::class,
            DemoProductSeeder::class, // Seeder untuk demo produk client
            DummyTransactionSeeder::class, // Seeder untuk data transaksi demo
            // AmoraSeeder::class,
            // AmoraTeenSeeder::class,
            // AzzuraSeeder::class,
            // GamisSeeder::class,
            // JameelaSeeder::class,
            // KianaKidSeeder::class,
            // KianaTeenSeeder::class,
            // LubnaSeeder::class,
            // MeccaKidSeeder::class,
            // MeccaMomsSeeder::class,
            // SabrinaSeeder::class,
            // YukkiSeeder::class,
            // StockMovementSeeder::class,
            // ExpenseSeeder::class,
        ]);
    }
}
