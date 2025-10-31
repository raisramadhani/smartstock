<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $produk = Product::with('productVariants')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->paginate(10);

        return view('product.index', compact('produk', 'search'));
    }



    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Product::create([
            'name' => $request->name
        ]);
        alert()->success('Berhasil', 'ProductProduk berhasil ditambahkan!');

        return redirect()->route('product.index');
    }
    public function edit($id)
    {
        $produk = Product::findOrFail($id);
        return view('product.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $produk = Product::findOrFail($id);
        $produk->update([
            'name' => $request->name
        ]);

        alert()->success('Berhasil', 'ProductProduk berhasil diperbarui!');
        return redirect()->route('product.index');
    }

    public function destroy($id)
    {
        $produk = Product::query()
            ->with([
                'productVariants',
                'productVariants.variantSizes',
            ])
            ->findOrFail($id);

        DB::beginTransaction();

        try {
            foreach ($produk->productVariants as $variant) {
                foreach ($variant->variantSizes as $variantSize) {
                    $variantSize->delete();
                }
                $variant->delete();
            }

            $produk->delete();

            DB::commit();

            alert()->success('Dihapus', 'ProductProduk berhasil dihapus!');

            return redirect()->route('product.index');
        } catch (\Exception $e) {
            DB::rollBack();

            alert()->error('Gagal', 'ProductProduk gagal dihapus!');

            return redirect()->route('product.index');
        }
    }
}
