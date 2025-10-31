<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Size;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MeccaKidSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::firstOrCreate(['name' => 'Mecca Kid']);

        $data = [
            '2' => [
                'BlacForest' => 30,
                'BungaPink' => 20,
                'Blue' => 8,
                'Gold' => 7,
                'CuteNavy' => 13,
                'Matahari' => 0,
            ],
            '3' => [
                'BlacForest' => 22,
                'BungaPink' => 0,
                'Blue' => 0,
                'Gold' => 0,
                'CuteNavy' => 6,
                'Matahari' => 0,
            ],
            '4' => [
                'BlacForest' => 21,
                'BungaPink' => 0,
                'Blue' => 0,
                'Gold' => 0,
                'CuteNavy' => 0,
                'Matahari' => 0,
            ],
            '5' => [
                'BlacForest' => 0,
                'BungaPink' => 0,
                'Blue' => 0,
                'Gold' => 0,
                'CuteNavy' => 0,
                'Matahari' => 0,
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

                $sku = strtoupper('MECCAKD-' . str_replace(' ', '', $sizeName) . '-' . str_replace(' ', '', $variantName));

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
