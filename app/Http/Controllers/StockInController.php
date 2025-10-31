<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMovement;
use App\Models\VariantSize;
use App\Helpers\StockMovementHelper;
use RealRashid\SweetAlert\Facades\Alert;

class StockInController extends Controller
{
    public function index()
    {
        $variants = VariantSize::whereHas('productVariant', function ($q) {
            $q->whereNull('deleted_at')
                ->whereHas('product', function ($q2) {
                    $q2->whereNull('deleted_at');
                })
                ->whereHas('variant', function ($q3) {
                    $q3->whereNull('deleted_at');
                });
        })
            ->whereHas('size', function ($q) {
                $q->whereNull('deleted_at');
            })
            ->with([
                'productVariant.product',
                'productVariant.variant',
                'size'
            ])
            ->get();

        $inTypes = collect(StockMovementHelper::getTypes())
            ->filter(fn($type) => $type['direction'] === 'in')
            ->keys()
            ->toArray();

        $stockMovements = StockMovement::whereHas('variantSize', function ($q) {
            $q->whereNull('deleted_at')
                ->whereHas('productVariant', function ($q2) {
                    $q2->whereNull('deleted_at')
                        ->whereHas('product', function ($q3) {
                            $q3->whereNull('deleted_at');
                        })
                        ->whereHas('variant', function ($q4) {
                            $q4->whereNull('deleted_at');
                        });
                });
        })
            ->with([
                'variantSize.productVariant.product',
                'variantSize.productVariant.variant'
            ])
            ->whereIn('type', $inTypes)
            ->latest()
            ->paginate(10);

        $types = \App\Helpers\StockMovementHelper::getTypes();
        $inTypes = array_filter($types, fn($type) => $type['direction'] === 'in');

        return view('stock-in.index', compact('variants', 'stockMovements', 'inTypes'));
    }

    public function store(Request $request)
    {
        $allowedTypes = collect(StockMovementHelper::getTypes())
            ->filter(fn($type) => $type['direction'] === 'in')
            ->keys()
            ->toArray();

        $request->validate([
            'variant_size_id' => 'required|exists:variant_sizes,id',
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:' . implode(',', $allowedTypes),
            'note' => 'nullable|string',
            'movement_at' => 'required|date',
        ]);

        $vs = VariantSize::find($request->variant_size_id);

        StockMovement::create([
            'variant_size_id' => $request->variant_size_id,
            'quantity' => $request->quantity,
            'type' => $request->type,
            'note' => $request->note,
            'production_cost' => $vs->production_cost,
            'original_price' => $vs->selling_price,
            'final_price' => $vs->selling_price,
            'movement_at' => $request->movement_at,
        ]);

        Alert::success('Berhasil', 'Stok masuk berhasil ditambahkan');
        return redirect()->route('stock-in.index');
    }
}
