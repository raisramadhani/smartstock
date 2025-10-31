<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'owner') {
            abort(403, 'Unauthorized access.');
        }
        $search = $request->input('search');
        $status = $request->input('status');
        $categoryId = $request->input('category_id');
        $dateRange = $request->input('date_range');

        if ($dateRange) {
            list($startDate, $endDate) = explode(' - ', $dateRange);
            $startDate = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
            $endDate = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
        } else {
            $startDate = Carbon::now()->startOfMonth()->startOfDay();
            $endDate = Carbon::now()->endOfMonth()->endOfDay();
        }

        $expenses = Expense::with('category')
            ->whereHas('category')
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('description', 'like', "%$search%")
                        ->orWhere('status', 'like', "%$search%")
                        ->orWhereHas('category', function ($q2) use ($search) {
                            $q2->where('name', 'like', "%$search%");
                        });
                    if (is_numeric($search)) {
                        $q->orWhere('amount', $search);
                    }
                });
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($categoryId, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(10);

        $expenses->each(function ($expense) {
            if ($expense->expense_date) {
                $expense->formatted_expense_date = Carbon::parse($expense->expense_date)->translatedFormat('l, j F Y');
            }
            if ($expense->due_date) {
                $expense->formatted_due_date = Carbon::parse($expense->due_date)->translatedFormat('l, j F Y');
            }
            if ($expense->paid_at) {
                $expense->formatted_paid_at = Carbon::parse($expense->paid_at)->translatedFormat('l, j F Y');
            }
        });

        $categories = ExpenseCategory::orderBy('name')->get();

        // Modifikasi compact untuk menyertakan variabel tanggal
        return view('expense.index', compact(
            'expenses',
            'search',
            'status',
            'categoryId',
            'categories',
            'startDate',
            'endDate'
        ));
    }

    public function create()
    {
        $categories = ExpenseCategory::all();
        return view('expense.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'paid_at' => 'nullable|date',
            'status' => 'required|in:lunas,pending'
        ]);

        Expense::create($request->all());

        Alert::success('Berhasil', 'Pengeluaran berhasil dicatat!');
        return redirect()->route('expense.index');
    }

    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        $categories = ExpenseCategory::all();
        return view('expense.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:expense_categories,id',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'paid_at' => 'nullable|date',
            'status' => 'required|in:lunas,pending'
        ]);

        $expense = Expense::findOrFail($id);
        $expense->update($request->all());

        Alert::success('Berhasil', 'Data pengeluaran berhasil diperbarui!');
        return redirect()->route('expense.index');
    }

    public function pay(Request $request, $id)
    {
        $request->validate([
            'paid_at' => 'required|date',
        ]);

        $expense = Expense::findOrFail($id);
        $expense->update([
            'paid_at' => $request->paid_at,
            'status' => 'lunas',
        ]);

        Alert::success('Berhasil', 'Tagihan telah dibayar!');
        return redirect()->route('expense.index');
    }

    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        Alert::success('Dihapus', 'Data pengeluaran berhasil dihapus!');
        return redirect()->route('expense.index');
    }
}
