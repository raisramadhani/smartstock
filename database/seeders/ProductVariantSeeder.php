<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Variant;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductVariantSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $variants = Variant::all();

        foreach ($products as $product) {
            $selectedVariants = $variants->random(rand(1, 3));

            foreach ($selectedVariants as $variant) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'variant_id' => $variant->id,
                ]);
            }
        }
    }
}
