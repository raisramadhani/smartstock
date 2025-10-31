<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Size;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LubnaSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::firstOrCreate(['name' => 'Lubna']);

        $data = [
            'XS' => [
                // Motif Lama
                'SunGold' => 14,
                'Red' => 9,
                'Azalea' => 0,
                'DustyBuu' => 22,
                'LoveBuu' => 30,
                'Black' => 21,
                'AlmondLime' => 12,
                'Anemo' => 17,
                // New (kosong stok)
                'Forest' => 0,
                'Hijau' => 0,
                'Cream' => 0,
                'Beruang' => 0,
                'MilkPink' => 0,
                'Donald' => 0,
                'KotakCherry' => 0,
            ],
            'S' => [
                // Motif Lama
                'GreenLight' => 20,
                'Uva' => 33,
                'Pinky' => 22,
                'BlackStrawberry' => 38,
                'LilacLove' => 38,
                'AlmondLime' => 25,
                'MaronPita' => 27,
                // New (kosong stok)
                'Forest' => 0,
                'Hijau' => 0,
                'Cream' => 0,
                'Beruang' => 0,
                'MilkPink' => 0,
                'Donald' => 0,
                'KotakCherry' => 0,
            ],
            'M' => [
                // Semua new motif stok 0
                'Forest' => 0,
                'Hijau' => 0,
                'Cream' => 0,
                'Beruang' => 0,
                'MilkPink' => 0,
                'Donald' => 0,
                'KotakCherry' => 0,
            ],
            'L' => [
                // Semua new motif stok 0
                'Forest' => 0,
                'Hijau' => 0,
                'Cream' => 0,
                'Beruang' => 0,
                'MilkPink' => 0,
                'Donald' => 0,
                'KotakCherry' => 0,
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

                $sku = strtoupper('LUBNA-' . $sizeName . '-' . str_replace(' ', '', $variantName));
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
