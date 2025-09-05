<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Auth::user()->expenses()->with('category')->latest()->get();
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $categories = Auth::user()->expenseCategories()->get();
        return view('expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string',
            'date' => 'required|date',
            'expense_category_id' => 'required|exists:expense_categories,id',
            'receipt' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // validasi untuk upload bukti
        ]);

        $data = $request->except('receipt');

        if ($request->hasFile('receipt')) {
            $path = $request->file('receipt')->store('receipts', 'public');
            $data['receipt_path'] = $path;
        }

        Auth::user()->expenses()->create($data);

        return redirect()->route('expenses.index')
                         ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }
    
    // Metode show, edit, update, destroy bisa ditambahkan dengan pola yang sama
}
