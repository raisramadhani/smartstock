<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    private function getOutTypes()
    {
        return collect(\App\Helpers\StockMovementHelper::getTypes())
            ->filter(fn($data) => $data['direction'] === 'out')
            ->keys()
            ->toArray();
    }

    public function index(Request $request)
    {
        $dateRange = $request->input('date_range');
        if ($dateRange) {
            [$startDate, $endDate] = explode(' - ', $dateRange);

            $startDate = Carbon::parse($startDate)->startOfDay();
            $endDate = Carbon::parse($endDate)->endOfDay();
        } else {
            $startDate = Carbon::today()->startOfDay();
            $endDate = Carbon::today()->endOfDay();
        }
        $startDateFormatted = \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y');
        $endDateFormatted = \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y');

        $previousStartDate = (clone $startDate)->subDays($endDate->diffInDays($startDate) + 1);
        $previousEndDate = (clone $startDate)->subDay();

        $totalPenjualan = StockMovement::whereIn('type', $this->getOutTypes())
            ->whereRaw('DATE(COALESCE(movement_at, created_at)) BETWEEN ? AND ?', [$startDate, $endDate])
            ->sum(DB::raw('ABS(quantity)'));

        $prevTotalPenjualan = StockMovement::whereIn('type', $this->getOutTypes())
            ->whereRaw('DATE(COALESCE(movement_at, created_at)) BETWEEN ? AND ?', [$previousStartDate, $previousEndDate])
            ->sum(DB::raw('ABS(quantity)'));

        $penjualanGrowth = $this->calculatePercentageChange($prevTotalPenjualan, $totalPenjualan);

        $totalOmzet = StockMovement::with('variantSize')
            ->whereIn('type', $this->getOutTypes())
            ->whereRaw('DATE(COALESCE(movement_at, created_at)) BETWEEN ? AND ?', [$startDate, $endDate])
            ->get()
            ->sum(function ($m) {
                $price = $m->final_price ?? $m->original_price ?? 0;
                return abs($m->quantity) * $price;
            });

        $prevTotalOmzet = StockMovement::with('variantSize')
            ->whereIn('type', $this->getOutTypes())
            ->whereRaw('DATE(COALESCE(movement_at, created_at)) BETWEEN ? AND ?', [$previousStartDate, $previousEndDate])
            ->get()
            ->sum(function ($m) {
                $price = $m->final_price ?? $m->original_price ?? 0;
                return abs($m->quantity) * $price;
            });

        $omzetGrowth = $this->calculatePercentageChange($prevTotalOmzet, $totalOmzet);

        $topSoldRaw = StockMovement::with(['variantSize' => function ($q) {
            $q->whereNull('deleted_at')
                ->with(['productVariant' => function ($q2) {
                    $q2->whereNull('deleted_at')
                        ->with([
                            'product' => fn($q3) => $q3->whereNull('deleted_at'),
                            'variant' => fn($q4) => $q4->whereNull('deleted_at')
                        ]);
                }]);
        }])
            ->whereIn('type', $this->getOutTypes())
            ->whereRaw('DATE(COALESCE(movement_at, created_at)) BETWEEN ? AND ?', [$startDate, $endDate])
            ->get();

        // Gabungkan berdasarkan "productName - variantName"
        $grouped = $topSoldRaw->filter(function ($item) {
            return $item->variantSize &&
                $item->variantSize->productVariant &&
                $item->variantSize->productVariant->product &&
                $item->variantSize->productVariant->variant;
        })->groupBy(function ($item) {
            $productName = $item->variantSize->productVariant->product->name;
            $variantName = $item->variantSize->productVariant->variant->name;
            return "{$productName} - {$variantName}";
        })->map(function ($group) {
            return $group->sum(fn($item) => abs($item->quantity));
        })->sortDesc()->take(5);

        $topProductLabels = $grouped->keys();
        $topProductValues = $grouped->values();

        $returnedProducts = StockMovement::with('variantSize.productVariant.product')
            ->select('variant_size_id', DB::raw('SUM(ABS(quantity)) as total_returned'))
            ->where('type', 'return_in')
            ->whereRaw('DATE(COALESCE(movement_at, created_at)) BETWEEN ? AND ?', [$startDate, $endDate])
            ->groupBy('variant_size_id')
            ->orderByDesc('total_returned')
            ->take(5)
            ->get();

        $returnProductLabels = $returnedProducts->map(function ($item) {
            return $item->variantSize->productVariant->product->name ?? 'Unknown';
        });

        $returnProductValues = $returnedProducts->pluck('total_returned');


        $penjualanData = StockMovement::select(
            DB::raw('DATE(COALESCE(movement_at, created_at)) as date'),
            DB::raw('SUM(ABS(quantity)) as total')
        )
            ->whereIn('type', $this->getOutTypes())
            ->whereRaw('DATE(COALESCE(movement_at, created_at)) BETWEEN ? AND ?', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $penjualanLabels = $penjualanData->pluck('date')->map(function ($date) {
            return Carbon::parse($date)->format('d M');
        });

        $penjualanValues = $penjualanData->pluck('total');

        $omzetData = StockMovement::with('variantSize')
            ->whereIn('type', $this->getOutTypes())
            ->whereRaw('DATE(COALESCE(movement_at, created_at)) BETWEEN ? AND ?', [$startDate, $endDate])
            ->get()
            ->groupBy(function ($item) {
                $date = $item->movement_at ?? $item->created_at;
                return $date->format('Y-m-d');
            })
            ->map(function ($group) {
                return $group->sum(function ($item) {
                    $price = $item->final_price ?? $item->original_price ?? 0;
                    return abs($item->quantity) * $price;
                });
            });
        $sortedOmzetData = $omzetData->sortKeys();

        $omzetLabels = $sortedOmzetData->keys()->map(function ($date) {
            return Carbon::parse($date)->format('d M');
        });

        $omzetValues = $sortedOmzetData->values();

        return view('admin.dashboard', compact(
            'totalPenjualan',
            'totalOmzet',
            'startDate',
            'endDate',
            'penjualanLabels',
            'penjualanValues',
            'omzetLabels',
            'omzetValues',
            'penjualanGrowth',
            'omzetGrowth',
            'startDateFormatted',
            'endDateFormatted',
            'topProductLabels',
            'topProductValues',
            'returnProductLabels',
            'returnProductValues',


        ));
    }
    private function calculatePercentageChange($old, $new)
    {
        if ($old == 0 && $new > 0) return 100;
        if ($old == 0 && $new == 0) return 0;
        return round((($new - $old) / $old) * 100, 2);
    }
}
