<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'income_category_id',
        'amount',
        'description',
        'date',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Mendapatkan kategori dari pemasukan ini.
     */
    public function category()
    {
        return $this->belongsTo(IncomeCategory::class, 'income_category_id');
    }

    /**
     * Mendapatkan user pemilik pemasukan ini.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

