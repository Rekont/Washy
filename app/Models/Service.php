<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // --- TAMBAHKAN INI ---
    protected $fillable = [
        'name',
        'price_per_kg',
        'unit',
    ];
}