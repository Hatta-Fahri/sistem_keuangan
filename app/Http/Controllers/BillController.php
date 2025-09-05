<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillController extends Controller
{
    public function index()
    {
        $bills = Auth::user()->bills()->latest()->get();
        return view('bills.index', compact('bills'));
    }

    public function create()
    {
        return view('bills.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_day' => 'required|integer|min:1|max:31',
        ]);

        Auth::user()->bills()->create($request->all());

        return redirect()->route('bills.index')
                         ->with('success', 'Tagihan berhasil ditambahkan.');
    }
    
    // Metode show, edit, update, destroy bisa ditambahkan dengan pola yang sama
}
