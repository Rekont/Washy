<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{

    public function create()
{
    // Ambil semua layanan untuk ditampilkan di halaman booking
    $services = \App\Models\Service::all();
    return view('customer.booking', compact('services'));
}

    public function store(Request $request)
{
    $request->validate([
        'service_id' => 'required',
        'user_voucher_id' => 'nullable|exists:user_vouchers,id',
    ]);

    Transaction::create([
        'user_id' => auth()->id(),
        'service_id' => $request->service_id,
        'user_voucher_id' => $request->user_voucher_id, // INI HARUS ADA
        'status' => 'booking',
        'weight' => 0,
        'total_price' => 0,
    ]);

    return redirect()->route('dashboard')->with('success', 'Booking berhasil!');
}
}