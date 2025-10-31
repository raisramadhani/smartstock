<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Size;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AmoraSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::firstOrCreate(
            ['name' => 'Amora']
        );

        $data = [
            '1' => [
                'Anemone' => 3,
                'RedPeach' => 36,
                'MiloLabu' => 21,
            ],
            '2' => [
                'BlackGreen' => 9,
                'Coklat' => 10,
                'Mustard' => 8,
                'Cherry' => 5,
                'ColdBlue' => null,
                'RedPeach' => null,
                'MaronBear' => null,
                'Ungu' => null,
                'YellFan' => null,
            ],
            '3' => [
                'Anemone' => 23,
                'Dongker' => 10,
                'MaroonTulip' => 16,
                'BlackMawar' => 14,
                'Cream' => null,
                'ColdBlue' => null,
                'RedPeach' => null,
                'MaronBear' => null,
                'Ungu' => null,
                'YellFan' => null,
            ],
            '4' => [
                'Cream' => null,
                'ColdBlue' => null,
                'RedPeach' => null,
                'MaronBear' => null,
                'Ungu' => null,
                'YellFan' => null,
            ],
            '5' => [
                'Cream' => null,
                'ColdBlue' => null,
                'RedPeach' => null,
                'MaronBear' => null,
                'Ungu' => null,
                'YellFan' => null,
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

                $sku = strtoupper('AMR-' . str_replace(' ', '', $sizeName) . '-' . str_replace(' ', '', $variantName));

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
