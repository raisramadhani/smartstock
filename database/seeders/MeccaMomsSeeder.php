<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Size;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MeccaMomsSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::firstOrCreate(['name' => 'Mecca Moms']);

        $size = Size::firstOrCreate(['name' => 'One Size']);

        $variants = [
            'BabyPink' => 6,
            'Navy' => 3,
            'Dusty' => 10,
            'Yellow' => 8,
            'Milo' => 5,
        ];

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

            $sku = strtoupper('MECCAMMS-' . str_replace(' ', '', $variantName));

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

    private function generateUniqueBarcode()
    {
        do {
            $barcode = mt_rand(10000, 99999); // 5 digit random angka

            $exists = DB::table('variant_sizes')->where('barcode', $barcode)->exists();
        } while ($exists);

        return $barcode;
    }
}
