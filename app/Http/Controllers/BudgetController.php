<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Auth::user()->budgets()->with('category')->latest()->get();
        return view('budgets.index', compact('budgets'));
    }

    public function create()
    {
        $categories = Auth::user()->expenseCategories()->get();
        return view('budgets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'year' => 'required|integer|min:2020',
            'month' => 'required|integer|min:1|max:12',
            'expense_category_id' => 'required|exists:expense_categories,id',
        ]);

        // Cek agar tidak ada budget duplikat untuk kategori, bulan, dan tahun yang sama
        $exists = Budget::where('user_id', Auth::id())
                        ->where('expense_category_id', $request->expense_category_id)
                        ->where('year', $request->year)
                        ->where('month', $request->month)
                        ->exists();

        if ($exists) {
            return back()->withErrors(['general' => 'Budget untuk kategori ini di periode tersebut sudah ada.']);
        }

        Auth::user()->budgets()->create($request->all());

        return redirect()->route('budgets.index')
                         ->with('success', 'Budget berhasil ditambahkan.');
    }

    // Metode show, edit, update, destroy bisa ditambahkan dengan pola yang sama
}
