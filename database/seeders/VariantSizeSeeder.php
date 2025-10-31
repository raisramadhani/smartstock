<?php

namespace Database\Seeders;

use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\VariantSize;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VariantSizeSeeder extends Seeder
{
    // public function run(): void
    // {

    //     $allSizes = Size::all()->keyBy('name');

    //     $numericGroup = collect(['1', '2', '3', '4', '5']);
    //     $alphaGroup = collect(['S', 'M', 'L', 'XL']);

    //     $productVariants = ProductVariant::all();

    //     foreach ($productVariants as $variant) {

    //         $selectedGroup = rand(0, 1) ? $numericGroup : $alphaGroup;

    //         foreach ($selectedGroup as $sizeName) {
    //             $size = $allSizes->get($sizeName);

    //             if ($size) {
    //                 VariantSize::create([
    //                     'product_variant_id' => $variant->id,
    //                     'size_id' => $size->id,
    //                     'sku' => strtoupper(Str::random(8)),
    //                     'minimum_stock' => rand(10, 100),
    //                     'production_cost' => rand(15000, 30000),
    //                     'selling_price' => rand(35000, 70000),
    //                     // 'barcode' => strtoupper(Str::random(12)),
    //                 ]);
    //             }
    //         }
    //     }
    // }

}
