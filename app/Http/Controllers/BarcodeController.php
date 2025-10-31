<?php

namespace App\Http\Controllers;

use App\Helpers\SoldToHelper;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\VariantSize;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Picqer\Barcode\BarcodeGeneratorPNG;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\StreamedResponse;

// Scan Produk Keluar (Terjual Normal/Diskon)
// Scan Produk Masuk
class BarcodeController extends Controller
{
    public function keluar()
    {
        // $stockMovements = StockMovement::with('variantSize.productVariant.product')
        //     ->whereIn('type', ['sds', 'adjustment_outss'])
        //     ->latest()
        //     ->paginate(10);

        return view('barcode.keluar', [
            'stockMovements' => collect([]),
            'soldToOptions' => SoldToHelper::soldOptions(),
            'defaultSoldTo' => SoldToHelper::getDefaultOption(),
        ]);
    }

    public function processKeluar(Request $request)
    {
        $data = collect($request->input('products', []));

        if ($data->isEmpty()) {
            return response()->json([
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        $uniqueBarcodes = $data->unique('barcode');

        $variants = VariantSize::query()
            ->with([
                'productVariant',
                'productVariant.variant',
                'productVariant.product',
                'size',
            ])
            ->whereIn('barcode', $uniqueBarcodes->pluck('barcode')->toArray())
            ->get()
            ->keyBy('barcode');

        if ($variants->isEmpty()) {
            return response()->json([
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        DB::beginTransaction();
        $inserted = 0;
        foreach ($data as $row) {
            $variant = $variants->get($row['barcode']);
            $productName = $variant?->productVariant?->product?->name . ' ' . $variant?->productVariant?->variant?->name . ' ' . $variant?->size?->name;
            try {
                $originalPrice = $variant->selling_price;
                $finalPrice = $row['price'] ?? $originalPrice;
                StockMovement::create([
                    'variant_size_id' => $variant->id,
                    'quantity' => -1,
                    'type' => $originalPrice - $finalPrice > 0 ? 'sold_by_discount' : 'sold',
                    'note' => 'Ditambahkan secara otomatis melalui scanner',
                    'production_cost' => $variant->production_cost,
                    'original_price' => $originalPrice,
                    'final_price' => $finalPrice,
                    'movement_at' => Carbon::createFromTimestamp($row['timestamp'] ?? time(), 'Asia/Jakarta'),
                    'created_at' => Carbon::createFromTimestamp($row['timestamp'] ?? time(), 'Asia/Jakarta'),
                    'updated_at' => Carbon::createFromTimestamp($row['timestamp'] ?? time(), 'Asia/Jakarta'),
                    'sold_to' => $row['sold_to'] ?? SoldToHelper::getDefaultOption(),
                ]);
                $inserted++;
            } catch (\Throwable $th) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Produk ' . $productName . ' gagal keluar satu',
                    'error' => $th->getMessage(),
                ], 400);
            }
        }

        try {
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'message' => 'Produk ' . $productName . ' gagal keluar satu',
                'error' => $th->getMessage(),
            ], 400);
        }

        return response()->json([
            'message' => 'Sejumlah ' . $inserted . ' produk telah keluar satu',
        ]);
        // foreach ($variants as $variant) {
        //     $productName = $variant?->productVariant?->product?->name . ' ' . $variant?->productVariant?->variant?->name . ' ' . $variant?->size?->name;

        //     $quantity = $data->where('barcode', $variant->barcode)->count();
        //     try {
        //         for ($i = 0; $i < $quantity; $i++) {
        //             StockMovement::create([
        //                 'variant_size_id' => $variant->id,
        //                 'quantity' => -1,
        //                 'type' => 'sold',
        //                 'note' => 'Ditambahkan secara otomatis melalui scanner',
        //                 'original_price' => $variant->selling_price,
        //             ]);
        //             $inserted++;
        //         }
        //         DB::commit();
        //     } catch (\Throwable $th) {
        //         DB::rollBack();
        //         return response()->json([
        //             'message' => 'Produk ' . $productName . ' gagal keluar satu',
        //             'error' => $th->getMessage(),
        //         ], 400);
        //     }
        // }


        // return response()->json([
        //     'message' => 'Sejumlah ' . $inserted . ' produk telah keluar satu',
        // ]);
    }

    public function product($id)
    {
        $product = Product::query()
            ->with(['variants.sizes', 'variants.variant', 'variants.sizes.size'])
            ->findOrFail($id);

        foreach ($product->variants as $variant) {
            foreach ($variant->sizes as $size) {
                if (!$size->barcode) {
                    $productName = substr(preg_replace('/[^a-zA-Z0-9\s]/', '', $product->name), 0, 7);
                    $variantName = substr(preg_replace('/[^a-zA-Z0-9\s]/', '', $variant->variant->name), 0, 7);
                    $sizeName = preg_replace('/[^a-zA-Z0-9\s]/', '', $size->size->name);
                    $name = "{$productName} {$variantName} {$sizeName}";
                    Alert::error("Produk {$name} tidak memiliki barcode", 'Silahkan tambahkan barcode terlebih dahulu di menu edit');
                    return redirect()->back();
                }
            }
        }

        // using StreamedResponse to wrap ZipStream functionality
        // for files on AWS s3.
        $response = new StreamedResponse(function () use ($product) {
            $zip = new \ZipStream\ZipStream(
                outputName: str($product->name)->slug()->append('.zip')->toString(),
                defaultEnableZeroHeader: true,
                contentType: 'application/octet-stream',
                comment: 'File barcode untuk produk ' . $product->name,
            );

            //loop keys - useful for multiple files
            foreach ($product->variants as $variant) {
                foreach ($variant->sizes as $size) {
                    $productName = substr(preg_replace('/[^a-zA-Z0-9\s]/', '', $product->name), 0, 7);
                    $variantName = substr(preg_replace('/[^a-zA-Z0-9\s]/', '', $variant->variant->name), 0, 7);
                    $sizeName = preg_replace('/[^a-zA-Z0-9\s]/', '', $size->size->name);
                    $filePath = "{$productName}-{$variantName}-{$sizeName}.png";
                    $barcode = generate_barcode($size->barcode, trim("{$productName} {$variantName} {$sizeName}"));
                    $zip->addFile($filePath, $barcode);
                }
            }

            $zip->finish();
        });

        return $response;
    }

    public function singleProduct($sizeId)
    {
        $variantSize = VariantSize::query()
            ->with([
                'productVariant',
                'productVariant.variant',
                'productVariant.product',
                'size',
            ])
            ->find($sizeId);

        if (empty($variantSize)) {
            abort(404);
        }


        $productName = substr(
            preg_replace('/[^a-zA-Z0-9\s]/', '', $variantSize?->productVariant?->product?->name ?? ''),
            0,
            7
        );
        $variantName = substr(
            preg_replace('/[^a-zA-Z0-9\s]/', '', $variantSize?->productVariant?->variant?->name),
            0,
            7
        );

        $sizeName = preg_replace('/[^a-zA-Z0-9\s]/', '', $variantSize?->size?->name);

        $text = trim("{$productName} {$variantName} {$sizeName}");

        if (!$variantSize->barcode) {
            Alert::error("Produk {$text} tidak memiliki barcode", 'Silahkan tambahkan barcode terlebih dahulu di menu edit');
            return redirect()->back();
        }

        return response()->streamDownload(function () use ($variantSize, $text) {
            $barcode = generate_barcode($variantSize->barcode, $text);
            echo $barcode;
        }, name: 'barcode ' . $text . '.png', headers: [
            'Content-Type' => 'image/png',
        ]);
    }

    public function masuk()
    {
        // $stockMovements = StockMovement::with('variantSize.productVariant.product')
        //     ->whereIn('type', ['sds', 'adjustment_outss'])
        //     ->latest()
        //     ->paginate(10);

        return view('barcode.masuk', [
            'stockMovements' => collect(),
        ]);
    }

    public function processMasuk(Request $request)
    {
        $data = collect($request->input('products', []));

        if ($data->isEmpty()) {
            return response()->json([
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        $uniqueBarcodes = $data->unique('barcode');

        $variants = VariantSize::query()
            ->with([
                'productVariant',
                'productVariant.variant',
                'productVariant.product',
                'size',
            ])
            ->whereIn('barcode', $uniqueBarcodes->pluck('barcode')->toArray())
            ->get();

        if ($variants->isEmpty()) {
            return response()->json([
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        DB::beginTransaction();
        $inserted = 0;
        foreach ($variants as $variant) {
            $productName = $variant?->productVariant?->product?->name . ' ' . $variant?->productVariant?->variant?->name . ' ' . $variant?->size?->name;

            $quantity = $data->where('barcode', $variant->barcode)->count();
            try {
                for ($i = 0; $i < $quantity; $i++) {
                    StockMovement::create([
                        'variant_size_id' => $variant->id,
                        'quantity' => 1,
                        'type' => 'production_in',
                        'note' => 'Ditambahkan secara otomatis melalui scanner',
                        'production_cost' => $variant->production_cost,
                        'original_price' => $variant->selling_price,
                        'final_price' => $variant->selling_price,
                        'movement_at' => now(),
                    ]);
                    $inserted++;
                }
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Produk ' . $productName . ' gagal masuk satu',
                    'error' => $th->getMessage(),
                ], 400);
            }
        }


        return response()->json([
            'message' => 'Sejumlah ' . $inserted . ' produk telah masuk satu',
        ]);
    }
}
