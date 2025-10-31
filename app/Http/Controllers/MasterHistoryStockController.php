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
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use App\Helpers\SoldToHelper;

class MasterHistoryStockController extends Controller
{

    public function index(Request $request)
    {
        $data = $this->getIndex($request);
        return view('master.history.stock.index', $data);
    }
    protected function getIndex(Request $request)
    {
        $search = $request->input('search');
        $filterTypes = $request->input('type', []);
        $dateRange = $request->input('date_range');

        // New sorting parameters
        $sortBy = $request->input('sort_by');
        $sortDirection = $request->input('sort_direction', 'asc'); // Default to 'asc'

        // Validate sortable columns to prevent errors/injection
        $allowedSortColumns = ['production_cost', 'original_price', 'final_price', 'created_at', 'movement_at']; // Add more if needed
        if ($sortBy && !in_array($sortBy, $allowedSortColumns)) {
            $sortBy = null; // Or set a default, e.g., 'created_at'
        }
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }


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

        $stockMovementsQuery = StockMovement::whereHas('variantSize', function ($q) {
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
            });

        // Apply sorting
        if ($sortBy) {
            $stockMovementsQuery->orderBy($sortBy, $sortDirection);
        } else {
            // Default sort if no specific sort_by is provided
            $stockMovementsQuery->latest('movement_at')->latest('created_at'); // Or just latest() if movement_at might be null
        }

        // Paginate and preserve current query string so filters persist across pages
        $stockMovements = $stockMovementsQuery->paginate(20);
        $stockMovements->appends($request->query());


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
            'soldOptions',
            'sortBy',          // Pass to view
            'sortDirection'    // Pass to view
        );
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:stock_movements,id',
            'quantity' => 'required|integer|min:1',
            'production_cost' => 'required|integer|min:0',
            'original_price' => 'required|integer|min:0',
            'final_price' => 'required|integer|min:0',
            'note' => 'nullable|string',
            'sold_to' => 'nullable',
        ]);

        $movement = StockMovement::findOrFail($request->id);

        // Ambil direction dari helper berdasarkan type stok ini
        $direction = \App\Helpers\StockMovementHelper::getDirection($movement->type);

        $quantity = $request->quantity;

        // Sesuaikan quantity berdasarkan direction
        if ($direction === 'out') {
            // direction 'out' berarti quantity disimpan negatif
            $quantity = -abs($quantity);
        } elseif ($direction === 'in') {
            // direction 'in' quantity positif
            $quantity = abs($quantity);
        }
        // untuk direction 'adjust' biarkan sesuai input (tidak diubah)

        $movement->quantity = $quantity;
        $movement->production_cost = $request->production_cost;
        $movement->original_price = $request->original_price;
        $movement->final_price = $request->final_price;
        $movement->note = $request->note;
        $movement->sold_to = $request->sold_to;
        $movement->save();

        Alert::success('Berhasil', 'Data stok berhasil diperbarui.');
        return redirect()->back();
    }


    public function destroy($id)
    {
        $stock = StockMovement::findOrFail($id);
        $stock->delete();

        Alert::success('Berhasil', 'Data stok berhasil dihapus.');
        return redirect()->back();
    }
}
