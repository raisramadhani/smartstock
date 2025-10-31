<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Variant;
use App\Models\Size;
use App\Models\ProductVariant;
use App\Models\VariantSize;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DasterController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role === 'admin') {
            $hasLowStock = VariantSize::whereColumn('current_stock', '<', 'minimum_stock')->exists();
            if ($hasLowStock) {
                session()->flash('showLowStockModal', true);
            }
        }
        $search = $request->input('search');
        // Validasi produk agar menampilkan variant&sizes yang tidak dihapus
        $products = Product::with([
            'productVariants' => function ($query) {
                $query->whereHas('variant', function ($q) {
                    $q->whereNull('deleted_at');
                })->with([
                    'variant' => function ($q) {
                        $q->whereNull('deleted_at');
                    },
                    'variantSizes' => function ($q) {
                        $q->whereHas('size', function ($s) {
                            $s->whereNull('deleted_at');
                        });
                    },
                    'variantSizes.size' => function ($q) {
                        $q->whereNull('deleted_at');
                    }
                ]);
            },
        ])

            ->when($search, function ($query, $search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhereHas('productVariants.variant', function ($query) use ($search) {
                        $query->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('productVariants.variantSizes', function ($query) use ($search) {
                        $query->where('sku', 'like', '%' . $search . '%');
                    });
            })
            ->whereHas('productVariants.variantSizes', function ($query) {
                $query->whereNotNull('size_id');
            })
            ->orderBy('name')
            ->paginate(5)
            ->appends(['search' => $search]);

        // Hapus session daster_return_url setelah digunakan
        session()->forget('daster_return_url');
        return view('daster.index', compact('products', 'search'));
    }

    public function create()
    {
        return view('daster.create', [
            'products' => Product::with('variants.sizes')->get(),
            'variants' => Variant::all(),
            'sizes' => Size::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variants' => 'required|array',
            'variants.*.variant_id' => 'required|exists:variants,id',
            'variants.*.sizes' => 'required|array',
            'variants.*.sizes.*.size_id' => 'required|exists:sizes,id',
            'variants.*.sizes.*.production_cost' => 'nullable|numeric|min:0',
            'variants.*.sizes.*.selling_price' => 'required|numeric|min:0',
            'variants.*.sizes.*.minimum_stock' => 'nullable|numeric',
            'variants.*.sizes.*.sku' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);

        foreach ($request->variants as $variantData) {
            $productVariant = $product->productVariants()->create([
                'variant_id' => $variantData['variant_id'],
            ]);

            foreach ($variantData['sizes'] as $sizeData) {
                $productVariant->variantSizes()->create([
                    'size_id' => $sizeData['size_id'],
                    'production_cost' => $sizeData['production_cost'] ?? 0,
                    'selling_price' => $sizeData['selling_price'],
                    'minimum_stock' => $sizeData['minimum_stock'],
                    'sku' => $sizeData['sku'],
                ]);
            }
        }
        alert()->success('Berhasil', 'Produk berhasil ditambahkan!');

        return redirect()->route('daster.index');
    }
    public function edit($id)
    {
        $product = Product::with('productVariants.variant', 'productVariants.variantSizes.size')
            ->whereHas('productVariants.variant')
            ->whereHas('productVariants.variantSizes.size')
            ->findOrFail($id);
        $variants = Variant::all();
        $sizes = Size::all();

        return view('daster.edit', compact('product', 'variants', 'sizes'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'variants' => 'required|array',
            'variants.*.variant_id' => 'required|exists:variants,id',
            'variants.*.sizes.*.size_id' => 'required|exists:sizes,id',
            'variants.*.sizes.*.production_cost' => 'nullable|numeric|min:0',
            'variants.*.sizes.*.selling_price' => 'required|numeric|min:0',
            'variants.*.sizes.*.minimum_stock' => 'nullable|numeric',
            'variants.*.sizes.*.sku' => 'nullable|string',
            'variants.*.sizes.*.barcode' => [
                'nullable',
                'numeric',
                'digits:5',
                Rule::unique('variant_sizes', 'barcode'),
            ],
        ]);

        /** @var Product */
        $product = Product::query()
            ->with(['variants', 'variants.sizes'])
            ->findOrFail($id);
        $variantIds = collect($request->variants)->pluck('variant_id')->toArray();

        foreach ($request->variants as $variantData) {
            $variant = $product->variants()->updateOrCreate([
                'variant_id' => $variantData['variant_id'],
            ]);

            if (!empty($variantData['sizes'])) {
                $sizeIds = collect($variantData['sizes'])->pluck('size_id')->toArray();
                foreach ($variantData['sizes'] as $sizeData) {
                    // Ambil data lama jika sudah ada
                    $existingSize = $variant->sizes()->where('size_id', $sizeData['size_id'])->first();

                    $updateData = [
                        'selling_price' => $sizeData['selling_price'],
                        'minimum_stock' => $sizeData['minimum_stock'],
                        'sku' => $sizeData['sku'],
                    ];

                    if (isset($sizeData['barcode'])) {
                        $updateData['barcode'] = $sizeData['barcode'];
                    }

                    // Hanya set production_cost jika dikirim dalam request
                    if (array_key_exists('production_cost', $sizeData)) {
                        $updateData['production_cost'] = $sizeData['production_cost'];
                    } elseif ($existingSize) {
                        // Pertahankan nilai production_cost lama jika tidak dikirim
                        $updateData['production_cost'] = $existingSize->production_cost;
                    }

                    $variant->sizes()->updateOrCreate([
                        'size_id' => $sizeData['size_id'],
                    ], $updateData);
                }

                $sizeDeleted = $variant->sizes->filter(function ($size) use ($sizeIds) {
                    return !in_array($size->size_id, $sizeIds);
                });

                foreach ($sizeDeleted as $size) {
                    $size->delete();
                }
            }
        }

        $variantDeleted = $product->variants->filter(function ($variant) use ($variantIds) {
            return !in_array($variant->variant_id, $variantIds);
        });

        foreach ($variantDeleted as $variant) {
            foreach ($variant->sizes as $size) {
                $size->delete();
            }
            $variant->delete();
        }

        alert()->success('Berhasil', 'Data daster berhasil diperbarui.');
        return redirect()->route('daster.index');
    }


    public function editMassal($id)
    {
        if (!session()->has('daster_return_url')) {
            session(['daster_return_url' => url()->previous()]);
        }
        $product = Product::findOrFail($id);

        // 1. Ambil data varian dan ukuran unik untuk dropdown
        $variants = $product->productVariants()
            ->with('variant')
            ->get()
            ->map(fn($pv) => $pv->variant)
            ->whereNotNull()
            ->unique('id')
            ->sortBy('name');

        $sizes = VariantSize::whereHas('productVariant', function ($query) use ($product) {
            $query->where('product_id', $product->id);
        })
            ->with('size')
            ->get()
            ->map(fn($vs) => $vs->size)
            ->whereNotNull()
            ->unique('id')
            ->sortBy('name');

        // 2. Ambil data lengkap untuk ditampilkan di tabel referensi
        $product->load([
            'productVariants' => function ($query) {
                $query->whereHas('variant', fn($q) => $q->whereNull('deleted_at'))
                    ->with([
                        'variant' => fn($q) => $q->whereNull('deleted_at'),
                        'variantSizes' => fn($q) => $q->whereHas('size', fn($s) => $s->whereNull('deleted_at'))
                            ->with(['size' => fn($s) => $s->whereNull('deleted_at')])
                            ->orderBy('size_id')
                    ]);
            }
        ]);
        $product->productVariants = $product->productVariants->filter(fn($pv) => $pv->variantSizes->isNotEmpty());

        return view('daster.edit-massal', compact('product', 'variants', 'sizes'));
    }

    public function updateMassal(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'variant_id' => 'required|string',
            'size_id' => 'required|string',
            'production_cost' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            alert()->error('Validasi Gagal', 'Harap periksa input Anda.');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $isOwner = Auth::check() && Auth::user()->role === 'owner';
        $productionCost = $request->input('production_cost');
        $sellingPrice = $request->input('selling_price');

        if (is_null($productionCost) && is_null($sellingPrice)) {
            alert()->error('Gagal', 'Anda harus mengisi setidaknya salah satu: HPP atau Harga Jual.');
            return redirect()->back()->withInput();
        }

        $updateData = [];
        if ($isOwner && !is_null($productionCost)) {
            $updateData['production_cost'] = $productionCost;
        }
        if (!is_null($sellingPrice)) {
            $updateData['selling_price'] = $sellingPrice;
        }

        if (empty($updateData)) {
            alert()->error('Gagal', 'Tidak ada data harga yang valid untuk diperbarui.');
            return redirect()->back()->withInput();
        }

        $query = VariantSize::query()
            ->whereHas('productVariant', fn($q) => $q->where('product_id', $product->id));

        if ($request->variant_id !== 'all') {
            $query->whereHas('productVariant', fn($q) => $q->where('variant_id', $request->variant_id));
        }

        if ($request->size_id !== 'all') {
            $query->where('size_id', $request->size_id);
        }

        DB::beginTransaction();
        try {
            $updatedCount = $query->update($updateData);
            DB::commit();

            if ($updatedCount > 0) {
                alert()->success('Berhasil', "Berhasil memperbarui harga untuk $updatedCount item.");
            } else {
                alert()->warning('Tidak Ada Perubahan', 'Tidak ada item yang cocok dengan kriteria yang dipilih.');
            }

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            alert()->error('Kesalahan', 'Terjadi kesalahan pada database saat memperbarui data.');
            return redirect()->back();
        }
    }
}
