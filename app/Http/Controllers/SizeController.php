<?php

namespace App\Http\Controllers;

use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class SizeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $ukuran = Size::with('variantSizes')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->paginate(10);

        return view('size.index', compact('ukuran', 'search'));
    }

    public function create()
    {
        return view('size.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Size::create([
            'name' => $request->name
        ]);
        alert()->success('Berhasil', 'Ukuran berhasil ditambahkan!');

        return redirect()->route('size.index');
    }
    public function edit($id)
    {
        $ukuran = Size::findOrFail($id);
        return view('size.edit', compact('ukuran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $ukuran = Size::findOrFail($id);
        $ukuran->update([
            'name' => $request->name
        ]);

        alert()->success('Berhasil', 'Ukuran berhasil diperbarui!');
        return redirect()->route('size.index');
    }

    public function destroy($id)
    {
        $ukuran = Size::query()
            ->with([
                'variantSizes'
            ])
            ->findOrFail($id);

        DB::beginTransaction();

        try {

            foreach ($ukuran->variantSizes as $vs) {
                $vs->productVariant()->delete();
                $vs->delete();
            }

            $ukuran->delete();

            alert()->success('Dihapus', 'Ukuran berhasil dihapus!');

            DB::commit();

            return redirect()->route('size.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Gagal', 'Ukuran gagal dihapus!');

            return redirect()->route('size.index');
        }
    }
}
