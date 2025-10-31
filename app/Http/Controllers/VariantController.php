<?php

namespace App\Http\Controllers;

use App\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class VariantController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $varian = Variant::with('productVariants')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->paginate(10);

        return view('variant.index', compact('varian', 'search'));
    }

    public function create()
    {
        return view('variant.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Variant::create([
            'name' => $request->name
        ]);
        alert()->success('Berhasil', 'Varian/Motif berhasil ditambahkan!');

        return redirect()->route('variant.index');
    }
    public function edit($id)
    {
        $varian = Variant::findOrFail($id);
        return view('variant.edit', compact('varian'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $varian = Variant::findOrFail($id);
        $varian->update([
            'name' => $request->name
        ]);

        alert()->success('Berhasil', 'Varian/Motif berhasil diperbarui!');
        return redirect()->route('variant.index');
    }

    public function destroy($id)
    {
        $varian = Variant::query()
            ->with([
                'productVariants',
                'productVariants.variantSizes'
            ])
            ->findOrFail($id);

        DB::beginTransaction();
        try {
            foreach ($varian->productVariants as $productVariant) {
                foreach ($productVariant->variantSizes as $variantSize) {
                    $variantSize->delete();
                }
                $productVariant->delete();
            }
            $varian->delete();

            DB::commit();

            alert()->success('Dihapus', 'Varian/Motif berhasil dihapus!');
            return redirect()->route('variant.index');
        } catch (\Throwable $th) {
            DB::rollBack();

            Alert::error('Gagal', 'Varian/Motif gagal dihapus! ');
            return redirect()->route('variant.index');
        }
    }
}
