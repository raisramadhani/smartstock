<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\VariantSize;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Helpers\StockMovementHelper;
use App\Helpers\SoldToHelper;
// Scan Produk Keluar (Terjual Harga Paket Hemat)
class PackageDealController extends Controller
{
    public function index()
    {
        // $stockMovements = StockMovement::with('variantSize.productVariant.product')
        //     ->whereIn('type', ['sds', 'adjustment_outss'])
        //     ->latest()
        //     ->paginate(10);

        return view('barcode.package-deal', [
            'stockMovements' => collect([]),
            'soldToOptions' => SoldToHelper::soldOptions(),
            'defaultSoldTo' => SoldToHelper::getDefaultOption(),
        ]);
    }

    public function store(Request $request)
    {
        $data = collect($request->input('products', []));

        if ($data->isEmpty()) {
            return response()->json([
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }
        // $firstRow = $data->first();
        // $timestamp = Carbon::createFromTimestamp($firstRow['timestamp'] ?? time(), 'Asia/Jakarta');

        // dd(
        //     'Raw timestamp from request:',
        //     $firstRow['timestamp'] ?? null,
        //     'Parsed timestamp:',
        //     $timestamp->toDateTimeString(),
        //     'Timezone:',
        //     $timestamp->timezone->getName()
        // );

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
                    'type' => StockMovementHelper::getStockMovementType('sold_by_package_deal'),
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
    }
}
