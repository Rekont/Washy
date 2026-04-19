<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // --- TAMBAHKAN BAGIAN INI (FILLABLE) ---
    protected $fillable = [
    'user_id', 'service_id', 'user_voucher_id', 'status', 'weight', 'total_price', 'payment_status'
];

    // --- RELASI (JANGAN DIHAPUS JIKA SUDAH ADA) ---
    
    // Relasi ke User (Customer)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    public function voucher()
{
    // Transaksi ini 'memiliki' satu voucher melalui kolom user_voucher_id
    return $this->belongsTo(UserVoucher::class, 'user_voucher_id');
}
}