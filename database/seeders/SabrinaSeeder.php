<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Size;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SabrinaSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::firstOrCreate(['name' => 'Sabrina']);

        $data = [
            '1' => [
                'GreenBotol' => 12,
                'Maron' => 14,
                'Grey' => 11,
                'Olive' => 11,
                'Black' => 11,
                'Lavender' => 3,
                'Black2' => 24,
                'MerahHati' => 28,
                'Hijau' => 17,
                'Lime' => 11,
                'FantaWhite' => 5,
            ],
            '2' => [
                'StarFlower' => null,
                'SageFlower' => null,
                'Lime' => null,
                'Maron' => null,
                'Dusty' => null,
                'BabyPink' => null,
            ],
            '3' => [
                // Motif Lama
                'Marissa' => 4,
                'BlueFruity' => 33,
                'Navy' => 14,
                'Black2' => 18,
                // New
                'StarFlower' => null,
                'SageFlower' => null,
                'Lime' => null,
                'Maron' => null,
                'Dusty' => null,
                'BabyPink' => null,
            ],
            '4' => [
                // Motif Lama
                'Marissa' => null,
                'BlueFruity' => null,
                // New
                'StarFlower' => null,
                'SageFlower' => null,
                'Lime' => null,
                'Maron' => null,
                'Dusty' => null,
                'BabyPink' => null,
            ],
            '5' => [
                'StarFlower' => null,
                'SageFlower' => null,
                'Lime' => null,
                'Maron' => null,
                'Dusty' => null,
                'BabyPink' => null,
            ],
        ];

        foreach ($data as $sizeName => $variants) {
            $size = Size::firstOrCreate(['name' => $sizeName]);

            foreach ($variants as $variantName => $stock) {
                if (trim($variantName) === '') continue;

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

                $sku = strtoupper('SBRNA-' . str_replace(' ', '', $sizeName) . '-' . str_replace(' ', '', $variantName));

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
                        'current_stock' => $stock ?? 0,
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
