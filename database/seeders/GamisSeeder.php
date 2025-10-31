<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Size;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GamisSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::firstOrCreate(['name' => 'Gamis']);

        $data = [
            'S' => [
                'Black' => 7,
                'Maron' => 0,
                'Yellow' => 11,
                'Dusty' => 0,
                'Denim' => 10,
                'Army' => 14,
                'Ocean' => 0,
                'Pegagan' => 5,
            ],
            'M' => [
                'Black' => 0,
                'Maron' => 0,
                'Yellow' => 0,
                'Dusty' => 0,
                'Denim' => 0,
                'Army' => 0,
                'Ocean' => 0,
                'Pegagan' => 0,
            ],
            'L' => [
                'Black' => 0,
                'Maron' => 0,
                'Yellow' => 0,
                'Dusty' => 0,
                'Denim' => 0,
                'Army' => 0,
                'Ocean' => 0,
                'Pegagan' => 0,
            ],
            'XL' => [
                'Black' => 0,
                'Maron' => 0,
                'Yellow' => 0,
                'Dusty' => 0,
                'Denim' => 0,
                'Army' => 0,
                'Ocean' => 0,
                'Pegagan' => 0,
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

                $sku = strtoupper('GAMIS-' . $sizeName . '-' . str_replace(' ', '', $variantName));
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
