<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\VariantSize;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class StockOpnameController extends Controller
{
    public function index(Request $request)
    {
        $stockOpnames = StockOpname::query()
            ->with([
                'user',
            ])
            ->latest()
            ->paginate(10);

        $notFinishedStockOpname = StockOpname::query()
            ->where('finished_at', null)
            ->first();


        return view('stock-opname.index', [
            'stockOpnames' => $stockOpnames,
            'notFinished' => $notFinishedStockOpname,
        ]);
    }

    public function store(Request $request)
    {
        $date = $request->input('date', now());

        try {
            $date = CarbonImmutable::parse($date);
        } catch (\Throwable $th) {
            $date = CarbonImmutable::now();
        }

        StockOpname::create([
            'user_id' => Auth::id(),
            'opname_date' => $date,
            'finished_at' => null,
            'total_deviation' => 0,
        ]);

        Alert::success('Berhasil', 'Stok Opname berhasil dicatat!');
        return redirect()->route('stockOpname.index');
    }

    public function edit(Request $request, $id)
    {
        $stockOpname = StockOpname::query()
            ->withCount('details')
            ->find($id);

        if (!$stockOpname) {
            abort(404);
        }

        $productsQuery = VariantSize::query()
            ->select(['id', 'product_variant_id', 'size_id', 'current_stock'])
            ->whereHas('productVariant')
            ->whereHas('productVariant.product')
            ->whereHas('productVariant.variant')
            ->whereHas('size')
            ->with([
                'size:id,name',
                'productVariant.product:id,name',
                'productVariant.variant:id,name',
                'stockOpname' => function ($query) use ($stockOpname) {
                    $query->select([
                        'id',
                        'variant_size_id',
                        'physical_stock',
                        'system_stock',
                        'stock_difference',
                        'stock_opname_id'
                    ]);
                    $query->where('stock_opname_id', $stockOpname->id);
                }
            ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $productsQuery->whereHas('productVariant.product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'done') {
                $productsQuery->whereHas('stockOpname', function ($q) use ($stockOpname) {
                    $q->where('stock_opname_id', $stockOpname->id);
                });
            } elseif ($request->status === 'not_done') {
                $productsQuery->whereDoesntHave('stockOpname', function ($q) use ($stockOpname) {
                    $q->where('stock_opname_id', $stockOpname->id);
                });
            }
        }

        $products = $productsQuery->get()->sortBy('productVariant.product.name');

        return view('stock-opname.edit', [
            'stockOpname' => $stockOpname,
            'products' => $products,
        ]);
    }


    public function updateStock(Request $request, $id)
    {
        $stockOpname = StockOpname::query()
            ->find($id);

        if (!$stockOpname) {
            abort(404);
        }

        $systemStock = (int) VariantSize::query()->where('id', $request->input('variant_size_id'))->first('current_stock')?->current_stock ?? 0;
        $physicalStock = (int) $request->input('physical_stock');
        $difference = $physicalStock - $systemStock;

        StockOpnameDetail::query()
            ->updateOrCreate([
                'stock_opname_id' => $stockOpname->id,
                'variant_size_id' => $request->input('variant_size_id'),
            ], [
                'system_stock' => $systemStock,
                'physical_stock' => $physicalStock,
                'stock_difference' => $difference,
                'stock_movement_id' => null,
            ]);

        Alert::info('Berhasil', 'Stok berhasil diperbarui!');

        return redirect()->route('stockOpname.edit', ['id' => $id]);
    }

    public function finish(Request $request, $id)
    {
        $stockOpname = StockOpname::query()
            ->with([
                'details',
                'details.variantSize',
            ])
            ->find($id);

        if (!$stockOpname) {
            abort(404);
        }

        DB::beginTransaction();
        try {
            $totalProducts = VariantSize::query()->count();
            $totalSystemStock = VariantSize::query()->sum('current_stock');
            foreach ($stockOpname->details as $row) {
                $stockMovement = StockMovement::create([
                    'variant_size_id' => $row->variant_size_id,
                    'quantity' => $row->stock_difference,
                    'type' => 'adjustment',
                    'note' => 'Adjusment by stock opname',
                    'production_cost' => $row->variantSize->production_cost,
                    'original_price' => $row->variantSize->selling_price,
                    'final_price' => $row->variantSize->selling_price,
                    'movement_at' => now(),
                ]);

                // Update secara silent agar tidak mentrigger observer
                $row->updateQuietly([
                    'stock_movement_id' => $stockMovement->id,
                ]);
            }
            $stockOpname->update([
                'finished_at' => now(),
                'total_products' => $totalProducts,
                'total_system_stock' => $totalSystemStock,
                'total_opnamed_products' => $stockOpname->details->count(),
                'total_unopnamed_products' => $totalProducts - $stockOpname->details->count(),
                'total_deviation' => $stockOpname->details->sum('stock_difference'),
            ]);
            DB::commit();

            Alert::success('Berhasil', 'Stok Opname berhasil selesai!');
        } catch (\Throwable $th) {
            DB::rollBack();
            Alert::error('Gagal', 'Stok Opname gagal selesai!');
        }

        return redirect()->route('stockOpname.index');
    }

    public function show(Request $request, $id)
    {
        $stockOpname = StockOpname::query()
            ->withCount('details')
            ->withSum('details', 'system_stock')
            ->withSum('details', 'physical_stock')
            ->find($id);

        if (!$stockOpname) {
            abort(404);
        }

        $products = VariantSize::query()
            ->select([
                'id',
                'product_variant_id',
                'size_id',
                'current_stock',
            ])
            ->with([
                'size:id,name',
                'productVariant.product:id,name',
                'productVariant.variant:id,name',
                'stockOpname' => function ($query) use ($stockOpname) {
                    $query->select([
                        'id',
                        'variant_size_id',
                        'physical_stock',
                        'system_stock',
                        'stock_difference',
                    ]);
                    $query->where('stock_opname_id', $stockOpname->id);
                }
            ])
            ->get()
            ->sortBy('productVariant.product.name');

        return view('stock-opname.view', [
            'stockOpname' => $stockOpname,
            'products' => $products,
        ]);
    }
}
