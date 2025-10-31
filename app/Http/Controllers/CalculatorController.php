<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMovement;
use Carbon\Carbon;

class CalculatorController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        $totalProductionIn = StockMovement::where('type', 'production_in')
            ->whereDate('created_at', $today)
            ->sum('quantity');

        $stockDetails = StockMovement::with([
            'variantSize.productVariant.product',
            'variantSize.productVariant.variant'
        ])
            ->where('type', 'production_in')
            ->whereDate('created_at', $today)
            ->get();

        // Group quantity per produk-variant dan simpan detail nama produk dan variant-nya
        $groupedProducts = [];

        foreach ($stockDetails as $stock) {
            $productName = optional($stock->variantSize->productVariant->product)->name ?? '-';
            $variantName = optional($stock->variantSize->productVariant->variant)->name ?? '-';

            $key = $productName . ' - ' . $variantName;

            if (!isset($groupedProducts[$key])) {
                $groupedProducts[$key] = 0;
            }

            $groupedProducts[$key] += $stock->quantity;
        }

        $tiktokPercent = (int) $request->input('tiktok_percent', 0);
        $shopeePercent = (int) $request->input('shopee_percent', 0);

        // Hitung stock TikTok dan Shopee per produk-variant berdasar proporsi
        $distribution = [];
        foreach ($groupedProducts as $key => $qty) {
            $tiktokQty = (int) floor($qty * ($tiktokPercent / 100));
            $shopeeQty = (int) floor($qty * ($shopeePercent / 100));

            $distribution[$key] = [
                'total' => $qty,
                'tiktok' => $tiktokQty,
                'shopee' => $shopeeQty,
                'remaining' => $qty - ($tiktokQty + $shopeeQty),
            ];
        }

        // Hitung total stock TikTok dan Shopee (bisa tidak persis sama dengan $tiktokStock global)
        $tiktokStock = array_sum(array_column($distribution, 'tiktok'));
        $shopeeStock = array_sum(array_column($distribution, 'shopee'));

        return view('calculator.index', compact(
            'totalProductionIn',
            'tiktokPercent',
            'shopeePercent',
            'tiktokStock',
            'shopeeStock',
            'distribution'
        ));
    }
}
