<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    // ✅ Nama tabel (jika tidak mengikuti konvensi Laravel)
    // protected $table = 'portfolios';
    
    // ✅ Fields yang bisa di-mass-assign
    protected $fillable = [
        'title',
        'description',
        'price',
        'image',
        'category',
        'is_active',
    ];
    
    // ✅ Casting untuk tipe data
    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}