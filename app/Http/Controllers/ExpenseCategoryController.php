<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseCategoryController extends Controller
{
    public function index()
    {
        $categories = Auth::user()->expenseCategories()->latest()->get();
        return view('expense_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('expense_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Auth::user()->expenseCategories()->create($request->all());

        return redirect()->route('expense-categories.index')
                         ->with('success', 'Kategori pengeluaran berhasil ditambahkan.');
    }

    public function edit(ExpenseCategory $expenseCategory)
    {
        abort_if($expenseCategory->user_id !== Auth::id(), 403);
        return view('expense_categories.edit', compact('expenseCategory'));
    }

    public function update(Request $request, ExpenseCategory $expenseCategory)
    {
        abort_if($expenseCategory->user_id !== Auth::id(), 403);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $expenseCategory->update($request->all());

        return redirect()->route('expense-categories.index')
                         ->with('success', 'Kategori pengeluaran berhasil diperbarui.');
    }

    public function destroy(ExpenseCategory $expenseCategory)
    {
        abort_if($expenseCategory->user_id !== Auth::id(), 403);

        $expenseCategory->delete();

        return redirect()->route('expense-categories.index')
                         ->with('success', 'Kategori pengeluaran berhasil dihapus.');
    }
}
