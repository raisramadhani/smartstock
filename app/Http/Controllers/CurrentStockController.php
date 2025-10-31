<?php

namespace App\Http\Controllers;

use App\Models\VariantSize;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CurrentStockController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role === 'admin') {
            $hasLowStock = VariantSize::whereColumn('current_stock', '<', 'minimum_stock')->exists();
            if ($hasLowStock) {
                session()->flash('showLowStockModal', true);
            }
        }
        $today = now()->translatedFormat('l, j F Y - H.i') . ' WIB';
        $query = VariantSize::with([
            'productVariant.product',
            'productVariant.variant',
            'size',
            'stockMovements'
        ]);

        $search = $request->input('search');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('sku', 'like', "%$search%")
                    ->orWhereHas('productVariant.product', function ($q) use ($search) {
                        $q->where('name', 'like', "%$search%");
                    })
                    ->orWhereHas('productVariant.variant', function ($q) use ($search) {
                        $q->where('name', 'like', "%$search%");
                    });
            });
        }

        $variantSizes = $query->get();

        $grouped = [];

        foreach ($variantSizes as $vs) {
            $productName = $vs->product_name;
            $sizeName = $vs->size->name ?? '-';
            $variantName = $vs->variant_name;
            $minimumStock = $vs->minimum_stock;
            $stock = $vs->current_stock;

            // Ambil created_at dari variant (motif)
            $variantCreatedAt = $vs->productVariant->variant->created_at ?? null;

            // Tentukan kategori motif (baru / lama)
            // Jika variant_created_at lebih dari 30 hari yang lalu, anggap sebagai lama

            $isNew = false;
            if ($variantCreatedAt) {
                $isNew = $variantCreatedAt->greaterThan(now()->subDays(30));
            }

            $typeKey = $isNew ? 'new' : 'old';

            // Struktur grouped jadi per produk, per kategori (baru / lama)
            $grouped[$productName][$typeKey]['sizes'][$sizeName][$variantName] = [
                'stock' => $stock,
                'minimum_stock' => $minimumStock
            ];
            $grouped[$productName][$typeKey]['all_variants'][] = $variantName;

            if (!isset($grouped[$productName][$typeKey]['total_stock'])) {
                $grouped[$productName][$typeKey]['total_stock'] = 0;
            }
            $grouped[$productName][$typeKey]['total_stock'] += $stock;
            $grouped[$productName][$typeKey]['minimum_stock'] = $minimumStock;
        }

        foreach ($grouped as &$product) {
            foreach (['new', 'old'] as $type) {
                if (isset($product[$type])) {
                    $product[$type]['all_variants'] = array_unique($product[$type]['all_variants']);
                    $product[$type]['total_variants'] = count($product[$type]['all_variants']);
                    $product[$type]['total_sizes'] = count($product[$type]['sizes']);
                }
            }
        }

        ksort($grouped);

        return view('current.stock.index', compact('grouped', 'search', 'today'));
    }
}
