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
use App\Helpers\SoldToHelper;

class ReportStockController extends Controller
{

    public function index(Request $request)
    {
        $data = $this->getIndex($request);
        return view('report.stock.index', $data);
    }
    protected function getIndex(Request $request)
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

        $variants = VariantSize::whereHas('productVariant', function ($q) {
            $q->whereNull('deleted_at')
                ->whereHas('product', fn($q) => $q->whereNull('deleted_at'))
                ->whereHas('variant', fn($q) => $q->whereNull('deleted_at'));
        })
            ->whereHas('size', fn($q) => $q->whereNull('deleted_at'))
            ->with([
                'productVariant.product',
                'productVariant.variant',
                'size'
            ])
            ->get();

        $stockMovements = StockMovement::whereHas('variantSize', function ($q) {
            $q->whereNull('deleted_at')
                ->whereHas('productVariant', function ($q) {
                    $q->whereNull('deleted_at')
                        ->whereHas('product', fn($q) => $q->whereNull('deleted_at'))
                        ->whereHas('variant', fn($q) => $q->whereNull('deleted_at'));
                })
                ->whereHas('size', fn($q) => $q->whereNull('deleted_at'));
        })
            ->with([
                'variantSize.productVariant.product',
                'variantSize.productVariant.variant',
                'variantSize.size'
            ])
            ->when(!empty($filterTypes), function ($query) use ($filterTypes) {
                $query->whereIn('type', $filterTypes);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('variantSize.productVariant.product', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.productVariant.variant', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.size', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween(DB::raw('DATE(COALESCE(movement_at, created_at))'), [$startDate, $endDate]);
            })
            ->latest()
            ->get();

        $stockMovements->transform(function ($stockMovement) {
            $stockMovement->quantity = abs($stockMovement->quantity);
            return $stockMovement;
        });

        $types = StockMovementHelper::getTypes();
        $soldOptions = SoldToHelper::soldOptions();
        return compact(
            'variants',
            'stockMovements',
            'search',
            'types',
            'filterTypes',
            'startDate',
            'endDate',
            'dateRange',
            'soldOptions'
        );
    }
    public function exportStockIndexPdf(Request $request)
    {
        $data = $this->getIndex($request);

        $pdf = Pdf::loadView('export.stock.index', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-detail-stok.pdf');
    }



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

        extract($this->getSummary($search, $filterTypes, $startDate, $endDate));

        $types = StockMovementHelper::getTypes();
        $soldOptions = SoldToHelper::soldOptions();
        return view('report.stock.summary', compact(
            'variants',
            'stockMovements',
            'search',
            'types',
            'filterTypes',
            'startDate',
            'endDate',
            'stockSummary',
            'soldOptions'
        ));
    }

    public function exportStockSummaryPdf(Request $request)
    {
        $search = $request->input('search');
        $filterTypes = $request->input('type', []);
        $dateRange = $request->input('date_range');

        if ($dateRange) {
            list($startDate, $endDate) = explode(' - ', $dateRange);
        } else {
            $startDate = Carbon::now()->startOfMonth()->toDateString();
            $endDate = Carbon::now()->endOfMonth()->toDateString();
        }

        extract($this->getSummary($search, $filterTypes, $startDate, $endDate));
        $soldOptions = SoldToHelper::soldOptions();
        $pdf = Pdf::loadView('export.stock.summary', [
            'stockSummary' => $stockSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'search' => $search,
            'filterTypes' => $filterTypes,
            'soldOptions' => $soldOptions,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-ringkasan-stok.pdf');
    }

    private function getSummary($search, $filterTypes, $startDate, $endDate)
    {
        $variants = VariantSize::whereNull('deleted_at')
            ->whereHas('productVariant', function ($q) {
                $q->whereNull('deleted_at')
                    ->whereHas('product', fn($q) => $q->whereNull('deleted_at'))
                    ->whereHas('variant', fn($q) => $q->whereNull('deleted_at'));
            })
            ->whereHas('size', fn($q) => $q->whereNull('deleted_at'))
            ->with([
                'productVariant.product',
                'productVariant.variant',
                'size'
            ])
            ->get();

        $stockMovements = StockMovement::whereHas('variantSize', function ($q) {
            $q->whereNull('deleted_at')
                ->whereHas('productVariant', function ($q) {
                    $q->whereNull('deleted_at')
                        ->whereHas('product', fn($q) => $q->whereNull('deleted_at'))
                        ->whereHas('variant', fn($q) => $q->whereNull('deleted_at'));
                })
                ->whereHas('size', fn($q) => $q->whereNull('deleted_at'));
        })
            ->with([
                'variantSize.productVariant.product',
                'variantSize.productVariant.variant',
                'variantSize.size'
            ])
            ->when(!empty($filterTypes), function ($query) use ($filterTypes) {
                $query->whereIn('type', $filterTypes);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('variantSize.productVariant.product', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.productVariant.variant', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.size', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween(DB::raw('DATE(COALESCE(movement_at, created_at))'), [$startDate, $endDate]);
            })
            ->latest()
            ->paginate(10);

        $stockSummary = StockMovement::whereHas('variantSize', function ($q) {
            $q->whereNull('deleted_at')
                ->whereHas('productVariant', function ($q) {
                    $q->whereNull('deleted_at')
                        ->whereHas('product', fn($q) => $q->whereNull('deleted_at'))
                        ->whereHas('variant', fn($q) => $q->whereNull('deleted_at'));
                })
                ->whereHas('size', fn($q) => $q->whereNull('deleted_at'));
        })
            ->when(!empty($filterTypes), function ($query) use ($filterTypes) {
                $query->whereIn('type', $filterTypes);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('variantSize.productVariant.product', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.productVariant.variant', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('variantSize.size', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                $query->whereBetween(DB::raw('DATE(COALESCE(movement_at, created_at))'), [$startDate, $endDate]);
            })
            ->select(
                'variant_size_id',
                DB::raw("SUM(CASE WHEN quantity > 0 THEN quantity ELSE 0 END) as total_in"),
                DB::raw("SUM(CASE WHEN quantity < 0 THEN ABS(quantity) ELSE 0 END) as total_out")
            )
            ->groupBy('variant_size_id')
            ->with([
                'variantSize.productVariant.product',
                'variantSize.productVariant.variant',
                'variantSize.size'
            ])
            ->get();

        return compact('variants', 'stockMovements', 'stockSummary');
    }

    public function runningLow(Request $request)
    {
        $today = now()->translatedFormat('l, j F Y - H.i') . ' WIB';
        $search = $request->input('search');

        $lowStocks = $this->getLowStocks($search);

        return view('report.stock.running-low', compact('lowStocks', 'search', 'today'));
    }

    public function exportRunningLowPdf(Request $request)
    {
        $today = now()->translatedFormat('l, j F Y - H.i') . ' WIB';
        $search = $request->input('search');

        $lowStocks = $this->getLowStocks($search);

        $pdf = PDF::loadView('export.stock.running-low', [
            'lowStocks' => $lowStocks,
            'search' => $search,
            'today' => $today,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('stok-dibawah-minimum-' . now()->format('Ymd_His') . '.pdf');
    }



    private function getLowStocks($search)
    {
        return VariantSize::with([
            'productVariant.product',
            'productVariant.variant',
            'size'
        ])
            ->whereColumn('current_stock', '<', 'minimum_stock')

            ->whereHas('productVariant.product', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->whereHas('productVariant.variant', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->whereHas('size', function ($query) {
                $query->whereNull('deleted_at');
            })

            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('productVariant.product', function ($q2) use ($search) {
                        $q2->whereNull('deleted_at')
                            ->where('name', 'like', "%{$search}%");
                    })
                        ->orWhereHas('productVariant.variant', function ($q2) use ($search) {
                            $q2->whereNull('deleted_at')
                                ->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('size', function ($q2) use ($search) {
                            $q2->whereNull('deleted_at')
                                ->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->get()
            ->groupBy(function ($item) {
                return $item->productVariant->product->name ?? 'Tanpa Nama Produk';
            });
    }
}
