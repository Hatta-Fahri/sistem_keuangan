<?php

namespace App\Http\Controllers;

use App\Models\IncomeCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua kategori pemasukan milik user yang sedang login.
     */
    public function index()
    {
        $categories = Auth::user()->incomeCategories()->latest()->paginate(10);
        return view('income_categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk membuat kategori pemasukan baru.
     */
    public function create()
    {
        return view('income_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan kategori pemasukan baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:income_categories,name,NULL,id,user_id,' . Auth::id(),
        ]);

        Auth::user()->incomeCategories()->create([
            'name' => $request->name,
        ]);

        return redirect()->route('income-categories.index')
                         ->with('success', 'Kategori pemasukan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     * (Opsional) Bisa digunakan untuk menampilkan detail satu kategori.
     */
    public function show(IncomeCategory $incomeCategory)
    {
        // Untuk aplikasi ini, kita mungkin tidak butuh halaman detail per kategori.
        // Redirect ke halaman index.
        return redirect()->route('income-categories.index');
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit kategori pemasukan.
     */
    public function edit(IncomeCategory $incomeCategory)
    {
        // Pastikan user hanya bisa mengedit kategorinya sendiri
        abort_if($incomeCategory->user_id !== Auth::id(), 403, 'Anda tidak diizinkan untuk mengakses halaman ini.');
        
        return view('income_categories.edit', compact('incomeCategory'));
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui data kategori pemasukan di database.
     */
    public function update(Request $request, IncomeCategory $incomeCategory)
    {
        abort_if($incomeCategory->user_id !== Auth::id(), 403, 'Anda tidak diizinkan untuk melakukan aksi ini.');

        $request->validate([
            'name' => 'required|string|max:255|unique:income_categories,name,' . $incomeCategory->id . ',id,user_id,' . Auth::id(),
        ]);

        $incomeCategory->update([
            'name' => $request->name,
        ]);

        return redirect()->route('income-categories.index')
                         ->with('success', 'Kategori pemasukan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus kategori pemasukan dari database.
     */
    public function destroy(IncomeCategory $incomeCategory)
    {
        abort_if($incomeCategory->user_id !== Auth::id(), 403, 'Anda tidak diizinkan untuk melakukan aksi ini.');
        
        // Opsional: Cek jika ada income yang masih terkait dengan kategori ini sebelum dihapus.
        // if ($incomeCategory->incomes()->exists()) {
        //     return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki data pemasukan.');
        // }

        $incomeCategory->delete();

        return redirect()->route('income-categories.index')
                         ->with('success', 'Kategori pemasukan berhasil dihapus.');
    }
}

