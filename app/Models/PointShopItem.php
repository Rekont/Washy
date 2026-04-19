<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointShopItem extends Model
{
    use HasFactory;

    // Pastikan ini ada agar bisa disimpan
    protected $fillable = [
        'name',
        'description',
        'points_required',
        'stock',
        // 'image', // Nanti jika ingin pakai gambar
    ];
}