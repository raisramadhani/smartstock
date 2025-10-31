<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Size;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class YukkiSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::firstOrCreate(['name' => 'Yukki']);

        $data = [
            'XS' => [
                'Black' => 44,
                'Milo' => 40,
                'Burgundy' => 27,
                'WhiteGreen' => 40,
                'PeachRusa' => 28,
                'Navy' => 49,
            ],
            'S' => [
                'Black' => 30,
                'Milo' => 21,
                'Burgundy' => 11,
                'WhiteGreen' => 20,
                'PeachRusa' => 12,
                'Navy' => 29,
            ],
            'M' => [
                'Black' => 17,
                'Milo' => 14,
                'Burgundy' => 0,
                'WhiteGreen' => 0,
                'PeachRusa' => 0,
                'Navy' => 6,
            ],
            'L' => [
                'Black' => 9,
                'Milo' => 0,
                'Burgundy' => 0,
                'WhiteGreen' => 0,
                'PeachRusa' => 0,
                'Navy' => 0,
            ],
        ];

        foreach ($data as $sizeName => $variants) {
            $size = Size::firstOrCreate(['name' => $sizeName]);

            foreach ($variants as $variantName => $stock) {
                $variant = Variant::firstOrCreate(['name' => $variantName]);

                $productVariant = DB::table('product_variants')->where([
                    'product_id' => $product->id,
                    'variant_id' => $variant->id,
                ])->first();

                if (!$productVariant) {
                    $productVariantId = DB::table('product_variants')->insertGetId([
                        'product_id' => $product->id,
                        'variant_id' => $variant->id,
                    ]);
                } else {
                    $productVariantId = $productVariant->id;
                }

                $sku = strtoupper('YKKI-' . $sizeName . '-' . str_replace(' ', '', $variantName));

                $barcode = $this->generateUniqueBarcode();

                $existsVariantSize = DB::table('variant_sizes')->where([
                    'product_variant_id' => $productVariantId,
                    'size_id' => $size->id,
                ])->first();

                if (!$existsVariantSize) {
                    DB::table('variant_sizes')->insert([
                        'product_variant_id' => $productVariantId,
                        'size_id' => $size->id,
                        'sku' => $sku,
                        'minimum_stock' => 100,
                        'current_stock' => $stock,
                        'barcode' => $barcode,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                }
            }
        }
    }

    private function generateUniqueBarcode()
    {
        do {
            $barcode = mt_rand(10000, 99999); // 5 digit random angka

            $exists = DB::table('variant_sizes')->where('barcode', $barcode)->exists();
        } while ($exists);

        return $barcode;
    }
}
