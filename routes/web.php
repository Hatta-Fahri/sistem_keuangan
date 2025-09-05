<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Import semua controller aplikasi kita
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomeCategoryController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Rute Halaman Awal
Route::get('/', function () {
    // Jika user sudah login, arahkan ke dashboard. Jika belum, tampilkan halaman welcome.
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

// Rute Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// Grup Rute yang Memerlukan Login (Authentication)
Route::middleware('auth')->group(function () {
    // Rute Profile Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==================================================================
    // == SEMUA RUTE APLIKASI KEUANGAN DITEMPATKAN DI SINI ==
    // ==================================================================

    Route::resource('income-categories', IncomeCategoryController::class);
    Route::resource('expense-categories', ExpenseCategoryController::class);
    Route::resource('incomes', IncomeController::class)->except(['show', 'edit', 'update']);
    Route::resource('expenses', ExpenseController::class)->except(['show', 'edit', 'update']);
    Route::resource('budgets', BudgetController::class);
    Route::resource('bills', BillController::class);

    // Rute untuk Laporan
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
});

// Ini adalah file rute untuk proses autentikasi (login, register, dll)
// Biarkan baris ini di paling bawah, jangan diubah.
require __DIR__.'/auth.php';

