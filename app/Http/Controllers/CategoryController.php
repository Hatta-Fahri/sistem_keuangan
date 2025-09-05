<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Menampilkan halaman manajemen kategori dengan dua tab.
     */
    public function index()
    {
        $user = Auth::user();

        // Mengambil data untuk kedua jenis kategori
        $incomeCategories = $user->incomeCategories()->latest()->get();
        $expenseCategories = $user->expenseCategories()->latest()->get();

        // Mengirim kedua data ke satu view
        return view('categories.index', compact('incomeCategories', 'expenseCategories'));
    }
}
