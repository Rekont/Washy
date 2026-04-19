@extends('adminlte::page')

@section('title', 'Laporan Analitik')

@section('content')
<div class="pt-4">
    <div class="mb-4">
        <h2 class="font-weight-bold text-dark">Laporan Analitik 📊</h2>
        <p class="text-muted">Pantau performa bisnis laundry Anda secara real-time.</p>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-primary text-white p-3" style="border-radius: 15px;">
                <small class="opacity-75 font-weight-bold">TOTAL PENDAPATAN (LUNAS)</small>
                <h2 class="font-weight-bold mt-2">Rp {{ number_format($totalRevenue) }}</h2>
                <i class="fas fa-wallet position-absolute" style="right: 20px; bottom: 20px; font-size: 3rem; opacity: 0.2;"></i>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-success text-white p-3" style="border-radius: 15px;">
                <small class="opacity-75 font-weight-bold">TOTAL TRANSAKSI</small>
                <h2 class="font-weight-bold mt-2">{{ $totalOrders }} <small style="font-size: 15px;">Order</small></h2>
                <i class="fas fa-shopping-basket position-absolute" style="right: 20px; bottom: 20px; font-size: 3rem; opacity: 0.2;"></i>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-info text-white p-3" style="border-radius: 15px;">
                <small class="opacity-75 font-weight-bold">TOTAL CUCIAN</small>
                <h2 class="font-weight-bold mt-2">{{ number_format($totalWeight, 1) }} <small style="font-size: 15px;">Kg/Unit</small></h2>
                <i class="fas fa-weight position-absolute" style="right: 20px; bottom: 20px; font-size: 3rem; opacity: 0.2;"></i>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="font-weight-bold">Tren Pendapatan Bulanan</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="font-weight-bold">Proporsi Layanan</h5>
                </div>
                <div class="card-body">
                    <canvas id="serviceChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 1. DATA GRAFIK PENDAPATAN
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxRevenue, {
        type: 'line',
        data: {
            labels: {!! json_encode($monthlyRevenue->pluck('month')) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($monthlyRevenue->pluck('sum')) !!},
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 5,
                pointBackgroundColor: '#4f46e5'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. DATA GRAFIK LAYANAN TERPOPULER
    const ctxService = document.getElementById('serviceChart').getContext('2d');
    new Chart(ctxService, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($popularServices->map(fn($s) => $s->service->name ?? 'Dihapus')) !!},
            datasets: [{
                data: {!! json_encode($popularServices->pluck('total')) !!},
                backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            },
            cutout: '70%'
        }
    });
</script>
@stop