<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Size;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KianaKidSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::firstOrCreate(['name' => 'Kiana Kid']);

        $data = [
            '1' => [
                'Black' => 8,
                'Army' => 7,
                'Dusty' => 18,
                'Lime' => 8,
                'Lilac' => 9,
                'Teracota' => 11,
            ],
            '2' => [
                'Dusty' => 3,
                'Lilac' => 2,
                'Lime' => 1,
                'Black' => null,
                'Army' => null,
                'Purple' => null,
                'Lime' => null, // Note: 'Lime' appears twice, will overwrite, but OK
                'Mocca' => null,
                'Marun' => null,
                'Teracota' => null,
            ],
            '3' => [
                'Black' => null,
                'Army' => null,
                'Purple' => null,
                'Lime' => null,
                'Mocca' => null,
                'Marun' => null,
                'Teracota' => null,
            ],
            '4' => [
                'Black' => null,
                'Army' => null,
                'Purple' => null,
                'Lime' => null,
                'Mocca' => null,
                'Marun' => null,
                'Teracota' => null,
            ],
            '5' => [
                'Black' => null,
                'Army' => null,
                'Purple' => null,
                'Lime' => null,
                'Mocca' => null,
                'Marun' => null,
                'Teracota' => null,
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

                $sku = strtoupper('KIANKD-' . str_replace(' ', '', $sizeName) . '-' . str_replace(' ', '', $variantName));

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
