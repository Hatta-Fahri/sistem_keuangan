<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama.
     */
    public function index()
    {
        // Nantinya, kita akan mengambil data ringkasan di sini
        // seperti total pemasukan, pengeluaran, dll.
        // dan mengirimkannya ke view.
        // Contoh:
        // $user = Auth::user();
        // $totalIncome = $user->incomes()->sum('amount');
        // $totalExpense = $user->expenses()->sum('amount');

        return view('dashboard'); // Kita akan membuat file view 'dashboard.blade.php' nanti
    }
}
