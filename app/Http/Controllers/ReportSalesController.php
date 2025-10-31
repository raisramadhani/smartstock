<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMovement;
use App\Models\VariantSize;
use App\Helpers\StockMovementHelper;
use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportSalesController extends Controller
{

    public function summary(Request $request)
    {
        $search = $request->input('search');
        $filterTypes = $request->input('type', []);
        $dateRange = $request->input('date_range');

        if ($dateRange) {
            list($startDate, $endDate) = explode(' - ', $dateRange);
        } else {
            $startDate = Carbon::now()->startOfMonth()->toDateString();
            $endDate = Carbon::now()->endOfMonth()->toDateString();
            $dateRange = $startDate . ' - ' . $endDate;
        }

        // Ambil hanya variant yang tidak di-soft-delete dan semua relasinya valid
        $variants = VariantSize::whereHas('productVariant', function ($q) {
            $q->whereNull('deleted_at')
                ->whereHas('product', fn($q2) => $q2->whereNull('deleted_at'))
                ->whereHas('variant', fn($q3) => $q3->whereNull('deleted_at'));
        })
            ->whereHas('size', fn($q) => $q->whereNull('deleted_at'))
            ->with([
                'productVariant.product',
                'productVariant.variant',
                'size'
            ])
            ->get();

        // Ambil stockMovements yang hanya memiliki relasi aktif (non-soft-deleted)
        $stockMovements = StockMovement::whereHas('variantSize', function ($q) {
            $q->whereNull('deleted_at')
                ->whereHas('productVariant', function ($q2) {
                    $q2->whereNull('deleted_at')
                        ->whereHas('product', fn($q3) => $q3->whereNull('deleted_at'))
                        ->whereHas('variant', fn($q4) => $q4->whereNull('deleted_at'));
                })
                ->whereHas('size', fn($q) => $q->whereNull('deleted_at'));
        })
            ->with([
                'variantSize.productVariant.product',
                'variantSize.productVariant.variant',
                'variantSize.size'
            ])
            ->when(!empty($filterTypes), fn($query) => $query->whereIn('type', $filterTypes))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('variantSize.productVariant.product', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.productVariant.variant', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.size', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($startDate && $endDate, fn($query) => $query->whereBetween(DB::raw('DATE(COALESCE(movement_at, created_at))'), [$startDate, $endDate]))
            ->latest()
            ->paginate(10);

        $types = StockMovementHelper::getTypes();

        // Query untuk summary
        $stockSummary = StockMovement::whereHas('variantSize', function ($q) {
            $q->whereNull('deleted_at')
                ->whereHas('productVariant', function ($q2) {
                    $q2->whereNull('deleted_at')
                        ->whereHas('product', fn($q3) => $q3->whereNull('deleted_at'))
                        ->whereHas('variant', fn($q4) => $q4->whereNull('deleted_at'));
                })
                ->whereHas('size', fn($q) => $q->whereNull('deleted_at'));
        })
            ->when(!empty($filterTypes), fn($query) => $query->whereIn('type', $filterTypes))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('variantSize.productVariant.product', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.productVariant.variant', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.size', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(
                $startDate && $endDate,
                fn($query) =>
                $query->whereBetween(DB::raw('DATE(COALESCE(movement_at, created_at))'), [$startDate, $endDate])
            )
            ->select(
                'variant_size_id',
                DB::raw("SUM(CASE WHEN type = 'return_in' THEN quantity ELSE 0 END) as total_return_in"),
                DB::raw("SUM(CASE WHEN type = 'sold' THEN -quantity ELSE 0 END) as total_sold"),
                DB::raw("SUM(CASE WHEN type = 'sold_by_discount' THEN -quantity ELSE 0 END) as total_sold_by_discount"),
                DB::raw("SUM(CASE WHEN type = 'sold_by_package_deal' THEN -quantity ELSE 0 END) as total_sold_by_package_deal"),
                DB::raw("SUM(CASE WHEN type = 'sold_by_pre_order' THEN -quantity ELSE 0 END) as total_sold_by_pre_order"),
                DB::raw("SUM(CASE WHEN type = 'sold_by_package_business' THEN -quantity ELSE 0 END) as total_sold_by_package_business"),
                DB::raw("SUM(CASE WHEN type IN ('sold', 'sold_by_discount', 'sold_by_package_deal', 'sold_by_pre_order', 'sold_by_package_business') THEN -quantity * COALESCE(production_cost, 0) ELSE 0 END) as total_hpp"),
                DB::raw("SUM(CASE WHEN type LIKE 'sold%' THEN -quantity * COALESCE(final_price, 0) ELSE 0 END) as total_omzet")
            )
            ->groupBy('variant_size_id')
            ->get();

        // Eager load relasi untuk tiap variant_size agar data lengkap
        $stockSummary->load([
            'variantSize.productVariant.product',
            'variantSize.productVariant.variant',
            'variantSize.size',
        ]);

        return view('report.sales.summary', compact(
            'stockSummary',
            'types',
            'search',
            'filterTypes',
            'dateRange',
            'startDate',
            'endDate'
        ));
    }

    public function exportSummaryPdf(Request $request)
    {
        $search = $request->input('search');
        $filterTypes = $request->input('type', []);
        $dateRange = $request->input('date_range');

        if ($dateRange) {
            list($startDate, $endDate) = explode(' - ', $dateRange);
        } else {
            $startDate = Carbon::now()->startOfMonth()->toDateString();
            $endDate = Carbon::now()->endOfMonth()->toDateString();
            $dateRange = $startDate . ' - ' . $endDate;
        }

        // Ambil hanya variant yang tidak di-soft-delete dan semua relasinya valid
        $variants = VariantSize::whereHas('productVariant', function ($q) {
            $q->whereNull('deleted_at')
                ->whereHas('product', fn($q2) => $q2->whereNull('deleted_at'))
                ->whereHas('variant', fn($q3) => $q3->whereNull('deleted_at'));
        })
            ->whereHas('size', fn($q) => $q->whereNull('deleted_at'))
            ->with([
                'productVariant.product',
                'productVariant.variant',
                'size'
            ])
            ->get();

        // Ambil stockMovements yang hanya memiliki relasi aktif (non-soft-deleted)
        $stockMovements = StockMovement::whereHas('variantSize', function ($q) {
            $q->whereNull('deleted_at')
                ->whereHas('productVariant', function ($q2) {
                    $q2->whereNull('deleted_at')
                        ->whereHas('product', fn($q3) => $q3->whereNull('deleted_at'))
                        ->whereHas('variant', fn($q4) => $q4->whereNull('deleted_at'));
                })
                ->whereHas('size', fn($q) => $q->whereNull('deleted_at'));
        })
            ->with([
                'variantSize.productVariant.product',
                'variantSize.productVariant.variant',
                'variantSize.size'
            ])
            ->when(!empty($filterTypes), fn($query) => $query->whereIn('type', $filterTypes))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('variantSize.productVariant.product', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.productVariant.variant', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.size', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($startDate && $endDate, fn($query) => $query->whereBetween(DB::raw('DATE(COALESCE(movement_at, created_at))'), [$startDate, $endDate]))
            ->latest()
            ->paginate(10);

        $types = StockMovementHelper::getTypes();

        // Query untuk summary
        $stockSummary = StockMovement::whereHas('variantSize', function ($q) {
            $q->whereNull('deleted_at')
                ->whereHas('productVariant', function ($q2) {
                    $q2->whereNull('deleted_at')
                        ->whereHas('product', fn($q3) => $q3->whereNull('deleted_at'))
                        ->whereHas('variant', fn($q4) => $q4->whereNull('deleted_at'));
                })
                ->whereHas('size', fn($q) => $q->whereNull('deleted_at'));
        })
            ->when(!empty($filterTypes), fn($query) => $query->whereIn('type', $filterTypes))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('variantSize.productVariant.product', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.productVariant.variant', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.size', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(
                $startDate && $endDate,
                fn($query) =>
                $query->whereBetween(DB::raw('DATE(COALESCE(movement_at, created_at))'), [$startDate, $endDate])
            )
            ->select(
                'variant_size_id',
                DB::raw("SUM(CASE WHEN type = 'return_in' THEN quantity ELSE 0 END) as total_return_in"),
                DB::raw("SUM(CASE WHEN type = 'sold' THEN -quantity ELSE 0 END) as total_sold"),
                DB::raw("SUM(CASE WHEN type = 'sold_by_discount' THEN -quantity ELSE 0 END) as total_sold_by_discount"),
                DB::raw("SUM(CASE WHEN type = 'sold_by_package_deal' THEN -quantity ELSE 0 END) as total_sold_by_package_deal"),
                DB::raw("SUM(CASE WHEN type = 'sold_by_pre_order' THEN -quantity ELSE 0 END) as total_sold_by_pre_order"),
                DB::raw("SUM(CASE WHEN type = 'sold_by_package_business' THEN -quantity ELSE 0 END) as total_sold_by_package_business"),
                DB::raw("SUM(CASE WHEN type IN ('sold', 'sold_by_discount', 'sold_by_package_deal', 'sold_by_pre_order', 'sold_by_package_business') THEN -quantity * COALESCE(production_cost, 0) ELSE 0 END) as total_hpp"),
                DB::raw("SUM(CASE WHEN type LIKE 'sold%' THEN -quantity * COALESCE(final_price, 0) ELSE 0 END) as total_omzet")
            )
            ->groupBy('variant_size_id')
            ->get();

        $pdf = Pdf::loadView('export.sales.summary', [
            'variants' => $variants,
            'stockSummary' => $stockSummary,
            'search' => $search,
            'filterTypes' => $filterTypes,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ])->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan-Summary-Penjualan.pdf');
    }
}
