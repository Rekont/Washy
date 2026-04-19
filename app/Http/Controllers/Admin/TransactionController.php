<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        // Ambil data transaksi terbaru, beserta data user dan service-nya
        $transactions = Transaction::with(['user', 'service'])->latest()->get();
        return view('admin.transactions.index', compact('transactions'));
    }

    public function updateStatus(Request $request, $id)
{
    // 1. Ambil transaksi beserta relasi voucher dan servicenya
    $trx = Transaction::with(['voucher', 'service'])->findOrFail($id);

    // 2. Hitung Harga Dasar
    $berat = $request->weight;
    $hargaPerKg = $trx->service->price_per_kg;
    $totalHarga = $berat * $hargaPerKg;

    // 3. LOGIKA DISKON (CEK VOUCHER)
    if ($trx->user_voucher_id && $trx->voucher) {
        $diskon = $trx->voucher->discount_value;
        $totalHarga = $totalHarga - $diskon;

        // 4. LOGIKA HANGUS
        // Voucher ditandai terpakai jika Admin mengubah status menjadi 'paid' (Lunas)
        if ($request->payment_status == 'paid') {
            $trx->voucher->update(['is_used' => true]);
        }
    }

    // Pastikan harga tidak negatif
    $totalHarga = ($totalHarga < 0) ? 0 : $totalHarga;

    // 5. Update Transaksi
    $trx->update([
        'weight' => $berat,
        'total_price' => $totalHarga,
        'status' => $request->status,
        'payment_status' => $request->payment_status,
    ]);

    return back()->with('success', 'Status diperbarui. Diskon voucher berhasil diterapkan!');
}
}