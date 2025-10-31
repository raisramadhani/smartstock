<?php

namespace Database\Seeders;

use App\Models\StockMovement;
use App\Models\VariantSize;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use App\Helpers\StockMovementHelper;

class StockMovementSeeder extends Seeder
{
    public function run(): void
    {
        $types = StockMovementHelper::getTypes();

        $variantSizes = VariantSize::all();

        if ($variantSizes->isEmpty()) {
            $this->command->warn('No VariantSize records found. Seed VariantSize first.');
            return;
        }

        for ($i = 0; $i < 10; $i++) {
            $typeKey = array_rand($types);
            $type = $types[$typeKey];
            $quantity = $this->getQuantityBasedOnDirection($type['direction']);
            $vs = $variantSizes->random();

            StockMovement::create([
                'variant_size_id' => $vs->id,
                'original_price' => $vs->selling_price,
                'final_price' => $vs->selling_price,
                'type' => $typeKey,
                'quantity' => $quantity,
                'note' => 'Generated stock movement (Today) #' . ($i + 1),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        for ($i = 0; $i < 30; $i++) {
            $randomDate = Carbon::now()->subDays(rand(1, 30))->setTime(rand(0, 23), rand(0, 59), rand(0, 59));
            $typeKey = array_rand($types);
            $type = $types[$typeKey];
            $quantity = $this->getQuantityBasedOnDirection($type['direction']);

            $vs = $variantSizes->random();

            StockMovement::create([
                'variant_size_id' => $vs->id,
                'original_price' => $vs->selling_price,
                'final_price' => $vs->selling_price,
                'type' => $typeKey,
                'quantity' => $quantity,
                'note' => 'Generated stock movement (This Month) #' . ($i + 1),
                'created_at' => $randomDate,
                'updated_at' => now(),
            ]);
        }

        for ($i = 10; $i < 40; $i++) {
            $randomDate = Carbon::now()->subDays(rand(1, 90))->setTime(rand(0, 23), rand(0, 59), rand(0, 59));
            $typeKey = array_rand($types);
            $type = $types[$typeKey];
            $quantity = $this->getQuantityBasedOnDirection($type['direction']);

            $vs = $variantSizes->random();

            StockMovement::create([
                'variant_size_id' => $vs->id,
                'original_price' => $vs->selling_price,
                'final_price' => $vs->selling_price,
                'type' => $typeKey,
                'quantity' => $quantity,
                'note' => 'Generated stock movement (Last 3 Months) #' . ($i + 1),
                'created_at' => $randomDate,
                'updated_at' => $randomDate,
            ]);
        }
    }

    private function getQuantityBasedOnDirection($direction)
    {
        switch ($direction) {
            case 'out':
                return -rand(20, 100);
            case 'in':
                return rand(20, 100);
            case 'adjust':
                return rand(0, 1) ? rand(20, 100) : -rand(20, 100);
            default:
                return 0;
        }
    }
}
