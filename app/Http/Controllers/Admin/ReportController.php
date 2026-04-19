<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // 1. Statistik Ringkas
        $totalRevenue = Transaction::where('payment_status', 'paid')->sum('total_price');
        $totalOrders = Transaction::count();
        $totalWeight = Transaction::sum('weight');

        // 2. Data untuk Grafik Pendapatan Bulanan (Fix: ONLY_FULL_GROUP_BY)
        $monthlyRevenue = Transaction::where('payment_status', 'paid')
            ->select(
                DB::raw('SUM(total_price) as sum'),
                DB::raw("DATE_FORMAT(created_at,'%M') as month"),
                DB::raw("MIN(created_at) as sort_date") // Ambil tanggal terkecil untuk pengurutan
            )
            ->groupBy('month')
            ->orderBy('sort_date', 'asc') // Urutkan berdasarkan tanggal asli, bukan string nama bulan
            ->get();

        // 3. Data Layanan Terpopuler (Pie Chart)
        $popularServices = Transaction::select('service_id', DB::raw('count(*) as total'))
            ->with('service')
            ->groupBy('service_id')
            ->get();

        return view('admin.reports.index', compact(
            'totalRevenue', 
            'totalOrders', 
            'totalWeight',
            'monthlyRevenue',
            'popularServices'
        ));
    }
}