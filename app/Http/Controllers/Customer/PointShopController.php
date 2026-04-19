<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PointShopItem;
use App\Models\UserVoucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PointShopController extends Controller
{
    // 1. Menampilkan Etalase Toko
    public function index()
    {
        // Ambil barang yang stoknya masih ada (opsional: atau tampilkan semua)
        $items = PointShopItem::all();
        return view('customer.point_shop', compact('items'));
    }

    // 2. Proses Tukar Poin (Redeem)
    public function redeem($id)
{
    $user = Auth::user();
    $item = PointShopItem::findOrFail($id);

    if ($user->points < $item->points_required) {
        return back()->with('error', 'Poin tidak cukup.');
    }

    if ($item->stock <= 0) {
        return back()->with('error', 'Stok habis.');
    }

    // --- LOGIKA BARU ---
    // Cek apakah item mengandung kata "Voucher"
    if (str_contains(strtolower($item->name), 'voucher')) {
        // Ambil angka dari nama (Misal: "Voucher 5000" jadi 5000)
        preg_match_all('!\d+!', $item->name, $matches);
        $discount = isset($matches[0][0]) ? (int)$matches[0][0] : 0;

        UserVoucher::create([
            'user_id' => $user->id,
            'name' => $item->name,
            'discount_value' => $discount,
        ]);
    }

    $user->decrement('points', $item->points_required);
    $item->decrement('stock');

    return back()->with('success', 'Berhasil menukar poin! Voucher/Barang sudah tersimpan.');
}

public function myVouchers()
{
    $user = auth()->user();
    
    // Ambil voucher yang belum dipakai
    $activeVouchers = $user->vouchers()->where('is_used', false)->orderBy('created_at', 'desc')->get();
    
    // Ambil voucher yang sudah terpakai
    $usedVouchers = $user->vouchers()->where('is_used', true)->orderBy('updated_at', 'desc')->get();

    return view('customer.vouchers', compact('activeVouchers', 'usedVouchers'));
}
}