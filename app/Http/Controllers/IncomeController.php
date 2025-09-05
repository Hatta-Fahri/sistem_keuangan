<?php

namespace App\Http\Controllers;

use App\Models\Income;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeController extends Controller
{
    /**
     * Menampilkan daftar semua pemasukan milik pengguna.
     */
    public function index()
    {
        // Mengambil semua data pemasukan milik user yang sedang login
        // with('incomeCategory') digunakan untuk eager loading agar lebih efisien
        $incomes = Auth::user()->incomes()->with('incomeCategory')->latest('date')->get();

        return view('incomes.index', compact('incomes'));
    }

    /**
     * Menampilkan form untuk membuat pemasukan baru.
     */
    public function create()
    {
        // Mengambil semua kategori pemasukan milik user untuk ditampilkan di dropdown
        $categories = Auth::user()->incomeCategories()->get();
        return view('incomes.create', compact('categories'));
    }

    /**
     * Menyimpan data pemasukan baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $validatedData = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'income_category_id' => 'required|exists:income_categories,id',
            'date' => 'required|date',
        ]);

        // Menyimpan data baru milik user yang sedang login
        Auth::user()->incomes()->create($validatedData);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('incomes.index')
                         ->with('success', 'Pemasukan baru berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     * (Method ini bisa diisi nanti jika perlu halaman detail)
     */
    public function show(Income $income)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     * (Method ini bisa diisi nanti)
     */
    public function edit(Income $income)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * (Method ini bisa diisi nanti)
     */
    public function update(Request $request, Income $income)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * (Method ini bisa diisi nanti)
     */
    public function destroy(Income $income)
    {
        //
    }
}

