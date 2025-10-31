<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMovement;
use App\Models\VariantSize;
use App\Helpers\StockMovementHelper;
use RealRashid\SweetAlert\Facades\Alert;
use App\Helpers\SoldToHelper;

class StockOutController extends Controller
{
    public function index()
    {
        $soldOptions = SoldToHelper::soldOptions();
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



        // Ambil semua type dengan direction 'out'
        $outTypes = collect(StockMovementHelper::getTypes())
            ->filter(fn($type) => $type['direction'] === 'out')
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
            ->whereIn('type', $outTypes)
            ->latest()
            ->paginate(10);


        // Ubah quantity ke nilai positif hanya untuk tampilan
        $stockMovements->getCollection()->transform(function ($stockMovement) {
            $stockMovement->quantity = abs($stockMovement->quantity);
            return $stockMovement;
        });

        $types = StockMovementHelper::getTypes();
        $outTypes = array_filter($types, fn($type) => $type['direction'] === 'out');

        return view('stock-out.index', compact('variants', 'stockMovements', 'outTypes', 'soldOptions'));
    }

    public function store(Request $request)
    {
        $allowedTypes = collect(StockMovementHelper::getTypes())
            ->filter(fn($type) => $type['direction'] === 'out')
            ->keys()
            ->toArray();
        $allowedSoldTo = array_keys(\App\Helpers\SoldToHelper::soldOptions());
        $request->validate([
            'variant_size_id' => 'required|exists:variant_sizes,id',
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:' . implode(',', $allowedTypes),
            'sold_to' => 'required|in:' . implode(',', $allowedSoldTo),
            'note' => 'nullable|string',
            'movement_at' => 'required|date',
        ]);

        // Memastikan quantity selalu negatif untuk stok keluar
        $quantity = -abs($request->quantity);

        $vs = VariantSize::find($request->variant_size_id);

        StockMovement::create([
            'variant_size_id' => $request->variant_size_id,
            'quantity' => $quantity,
            'type' => $request->type,
            'sold_to' => $request->sold_to,
            'note' => $request->note,
            'production_cost' => $vs->production_cost,
            'original_price' => $vs->selling_price,
            'final_price' => $vs->selling_price,
            'movement_at' => $request->movement_at,
        ]);

        Alert::success('Berhasil', 'Stok keluar berhasil ditambahkan');
        return redirect()->route('stock-out.index');
    }
}
