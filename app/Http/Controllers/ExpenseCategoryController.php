<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ExpenseCategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $expenseCategory = ExpenseCategory::when($search, function ($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%');
        })
            ->paginate(10);

        return view('expense-category.index', compact('expenseCategory', 'search'));
    }

    public function create()
    {
        return view('expense-category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        ExpenseCategory::create([
            'name' => $request->name
        ]);

        Alert::success('Berhasil', 'Kategori pengeluaran berhasil ditambahkan!');
        return redirect()->route('expense-category.index');
    }

    public function edit($id)
    {
        $expenseCategory = ExpenseCategory::findOrFail($id);
        return view('expense-category.edit', compact('expenseCategory'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $expenseCategory = ExpenseCategory::findOrFail($id);
        $expenseCategory->update([
            'name' => $request->name
        ]);

        Alert::success('Berhasil', 'Kategori pengeluaran berhasil diperbarui!');
        return redirect()->route('expense-category.index');
    }

    public function destroy($id)
    {
        $expenseCategory = ExpenseCategory::findOrFail($id);
        $expenseCategory->delete();

        Alert::success('Dihapus', 'Kategori pengeluaran berhasil dihapus!');
        return redirect()->route('expense-category.index');
    }
}
