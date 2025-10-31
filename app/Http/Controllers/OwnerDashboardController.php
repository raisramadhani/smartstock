<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Expense;
use App\Models\Asset;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Helpers\AssetHelper;
// Ada salah logika created_at dan movement_at dan expense_date
class OwnerDashboardController extends Controller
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

        // HPP berasal dari penjumlahan production_cost dan expense category Produksi
        // HPP yang tampil adalah dari stock movement dengan type production_in bukan dari produk terjual lalu mengambil harga modal
        // $totalProductionCostStock = StockMovement::with('variantSize')
        //     ->where('type', 'production_in')
        //     ->whereRaw('DATE(COALESCE(movement_at, created_at)) BETWEEN ? AND ?', [$startDate, $endDate])
        //     ->get()
        //     ->sum(fn($m) => abs($m->quantity) * ($m->variantSize->production_cost ?? 0));
        // $totalProductionCostExpense = Expense::whereHas('category', function ($q) {
        //     $q->where('name', 'Produksi');
        // })
        //     ->whereBetween('expense_date', [$startDate, $endDate])
        //     ->sum('amount');
        // $totalProductionCost = $totalProductionCostStock + $totalProductionCostExpense;

        // $prevTotalProductionCostStock = StockMovement::with('variantSize')
        //     ->where('type', 'production_in')
        //     ->whereRaw('DATE(COALESCE(movement_at, created_at)) BETWEEN ? AND ?', [$previousStartDate, $previousEndDate])
        //     ->get()
        //     ->sum(fn($m) => abs($m->quantity) * ($m->variantSize->production_cost ?? 0));

        // $prevTotalProductionCostExpense = Expense::whereHas('category', function ($q) {
        //     $q->where('name', 'Produksi');
        // })
        //     ->whereBetween('expense_date', [$previousStartDate, $previousEndDate])
        //     ->sum('amount');

        // $prevTotalProductionCost = $prevTotalProductionCostStock + $prevTotalProductionCostExpense;

        // $productionCostGrowth = $this->calculatePercentageChange($prevTotalProductionCost, $totalProductionCost);

        $totalProductionCostStock = StockMovement::with('variantSize')
            ->whereIn('type', $this->getOutTypes())
            ->whereRaw('DATE(COALESCE(movement_at, created_at)) BETWEEN ? AND ?', [$startDate, $endDate])
            ->get()
            ->sum(function ($m) {
                $cost = $m->production_cost ?? ($m->variantSize->production_cost ?? 0);
                return abs($m->quantity) * $cost;
            });

        $totalProductionCostExpense = Expense::whereHas('category', function ($q) {
            $q->where('name', 'Produksi');
        })
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->sum('amount');

        $totalProductionCost = $totalProductionCostStock + $totalProductionCostExpense;

        $prevTotalProductionCostStock = StockMovement::with('variantSize')
            ->whereIn('type', $this->getOutTypes())
            ->whereRaw('DATE(COALESCE(movement_at, created_at)) BETWEEN ? AND ?', [$previousStartDate, $previousEndDate])
            ->get()
            ->sum(function ($m) {
                $cost = $m->production_cost ?? ($m->variantSize->production_cost ?? 0);
                return abs($m->quantity) * $cost;
            });

        $prevTotalProductionCostExpense = Expense::whereHas('category', function ($q) {
            $q->where('name', 'Produksi');
        })
            ->whereBetween('expense_date', [$previousStartDate, $previousEndDate])
            ->sum('amount');

        $prevTotalProductionCost = $prevTotalProductionCostStock + $prevTotalProductionCostExpense;

        $productionCostGrowth = $this->calculatePercentageChange($prevTotalProductionCost, $totalProductionCost);

        $totalPengeluaran = Expense::where('status', 'lunas')
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->sum('amount');

        $prevTotalPengeluaran = Expense::where('status', 'lunas')
            ->whereBetween('expense_date', [$previousStartDate, $previousEndDate])
            ->sum('amount');

        $pengeluaranGrowth = $this->calculatePercentageChange($prevTotalPengeluaran, $totalPengeluaran);

        // Total Aset Aktif
        $activeStatuses = collect(AssetHelper::statusOptions())
            ->filter(fn($status) => $status['active'] === true)
            ->keys()
            ->toArray();

        $totalAsset = Asset::whereIn('status', $activeStatuses)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $prevTotalAsset = Asset::whereIn('status', $activeStatuses)
            ->whereBetween('created_at', [$previousStartDate, $previousEndDate])
            ->count();

        $assetGrowth = $this->calculatePercentageChange($prevTotalAsset, $totalAsset);

        // Total Nominal Aset Aktif
        $amountAsset = Asset::whereIn('status', $activeStatuses)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('SUM(quantity * purchase_price) as total')
            ->value('total');

        $prevAmountAsset = Asset::whereIn('status', $activeStatuses)
            ->whereBetween('created_at', [$previousStartDate, $previousEndDate])
            ->selectRaw('SUM(quantity * purchase_price) as total')
            ->value('total');

        $amountAssetGrowth = $this->calculatePercentageChange($prevAmountAsset, $amountAsset);

        $totalProfit = $totalOmzet - ($totalProductionCost + $totalPengeluaran);

        $prevTotalProfit = $prevTotalOmzet - ($prevTotalProductionCost + $prevTotalPengeluaran);

        $profitGrowth = $this->calculatePercentageChange($prevTotalProfit, $totalProfit);

        $totalTagihan = Expense::where('status', 'pending')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('amount');

        $prevTotalTagihan = Expense::where('status', 'pending')
            ->whereBetween('created_at', [$previousStartDate, $previousEndDate])
            ->sum('amount');

        $tagihanGrowth = $this->calculatePercentageChange($prevTotalTagihan, $totalTagihan);

        $penjualanData = StockMovement::select(
            DB::raw('DATE(created_at) as date'),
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
                return ($item->movement_at ?? $item->created_at)->format('Y-m-d');
            })
            ->map(function ($group) {
                return $group->sum(function ($item) {
                    // Prioritaskan final_price, fallback ke original_price
                    $price = $item->final_price ?? $item->original_price ?? 0;
                    return abs($item->quantity) * $price;
                });
            });


        $sortedOmzetData = $omzetData->sortKeys();

        $omzetLabels = $sortedOmzetData->keys()->map(function ($date) {
            return Carbon::parse($date)->format('d M');
        });

        $omzetValues = $sortedOmzetData->values();

        // Grafik Omzet per Bulan
        $omzetBulananData = StockMovement::select(
            DB::raw("DATE_FORMAT(COALESCE(movement_at, created_at), '%Y-%m') as bulan"),
            DB::raw("SUM(ABS(quantity) * COALESCE(final_price, original_price, 0)) as total")
        )
            ->whereIn('type', $this->getOutTypes())
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get();

        $omzetBulananLabels = $omzetBulananData->pluck('bulan')->map(function ($bulan) {
            return Carbon::createFromFormat('Y-m', $bulan)->format('M Y');
        });
        $omzetBulananValues = $omzetBulananData->pluck('total');

        // Grafik omzet per Tahun
        $omzetTahunanData = StockMovement::select(
            DB::raw("YEAR(COALESCE(movement_at, created_at)) as tahun"),
            DB::raw("SUM(ABS(quantity) * COALESCE(final_price, original_price, 0)) as total")
        )
            ->whereIn('type', $this->getOutTypes())
            ->groupBy('tahun')
            ->orderBy('tahun', 'asc')
            ->get();

        $omzetTahunanLabels = $omzetTahunanData->pluck('tahun');
        $omzetTahunanValues = $omzetTahunanData->pluck('total');

        return view('owner.dashboard', compact(
            'totalPenjualan',
            'totalOmzet',
            'totalProfit',
            'totalProductionCost',
            'totalPengeluaran',
            'totalTagihan',
            'totalAsset',
            'amountAsset',
            'assetGrowth',
            'amountAssetGrowth',
            'startDate',
            'endDate',
            'penjualanLabels',
            'penjualanValues',
            'omzetLabels',
            'omzetValues',
            'penjualanGrowth',
            'omzetGrowth',
            'pengeluaranGrowth',
            'tagihanGrowth',
            'profitGrowth',
            'productionCostGrowth',
            'startDateFormatted',
            'endDateFormatted',
            'omzetBulananLabels',
            'omzetBulananValues',
            'omzetTahunanLabels',
            'omzetTahunanValues'
        ));
    }
    private function calculatePercentageChange($old, $new)
    {
        $old = (float) $old;
        $new = (float) $new;

        if ($old === 0.0) {
            if ($new === 0.0) {
                return 0;
            }
            return 100;
        }

        return round((($new - $old) / $old) * 100, 2);
    }
}
