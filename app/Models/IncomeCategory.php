<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomeCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
    ];

    // Relasi ke tabel users (Satu kategori dimiliki oleh satu user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke tabel incomes (Satu kategori bisa memiliki banyak pemasukan)
    public function incomes()
    {
        return $this->hasMany(Income::class);
    }
}
