<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Size;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JameelaSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::firstOrCreate(['name' => 'Jameela']);

        $data = [
            'S' => [
                'BabyFlowers' => 32,
                'PinkBunga' => 30,
                'BearKelinci' => 7,
                'YellowKelinci' => 22,
            ],
            'M' => [
                'BabyFlowers' => 14,
                'PinkBunga' => 11,
                'BearKelinci' => 13,
                'YellowKelinci' => 0,
            ],
            'L' => [
                'BabyFlowers' => 0,
                'PinkBunga' => 0,
                'BearKelinci' => 0,
                'YellowKelinci' => 0,
            ],
            'XL' => [
                'BabyFlowers' => 0,
                'PinkBunga' => 0,
                'BearKelinci' => 0,
                'YellowKelinci' => 0,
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

                $sku = strtoupper('JAMEELA-' . $sizeName . '-' . str_replace(' ', '', $variantName));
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
