@extends('adminlte::page')

@section('content')
<div class="container-fluid pt-4 fade-in-up">
    
    <div class="card border-0 shadow-lg overflow-hidden mb-4" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); border-radius: 25px !important;">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center">
                <div class="col-md-7 text-white">
                    <h5 class="opacity-75 mb-1">Selamat datang kembali,</h5>
                    <h1 class="font-weight-bold mb-3">{{ Auth::user()->name }} 
                        @if(Auth::user()->is_member) 
                            <span class="badge badge-warning text-xs ml-2" style="font-size: 14px; vertical-align: middle;">VIP MEMBER</span> 
                        @endif
                    </h1>
                    <p class="mb-4 opacity-75">Cucian menumpuk? Tenang, bawa ke sini dan biarkan kami menyulapnya menjadi bersih, wangi, dan rapi secepat kilat!</p>
                    <div class="d-flex flex-wrap shadow-sm rounded-lg p-3 glass-card">
                        <div class="mr-4 border-right pr-4 border-white-50">
                            <small class="d-block opacity-75 text-white text-uppercase font-weight-bold" style="font-size: 10px; letter-spacing: 1px;">Loyalty Points</small>
                            <span class="h4 font-weight-bold text-white"><i class="fas fa-coins mr-2 text-warning"></i>{{ Auth::user()->points }}</span>
                        </div>
                        <div>
                            <small class="d-block opacity-75 text-white text-uppercase font-weight-bold" style="font-size: 10px; letter-spacing: 1px;">Total Order</small>
                            <span class="h4 font-weight-bold text-white"><i class="fas fa-history mr-2"></i>{{ $transactions->count() }}x</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 d-none d-md-block text-center text-white">
                    <i class="fas fa-sparkles fa-3x mb-3 d-block opacity-50"></i>
                    <i class="fas fa-tshirt fa-10x opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-6 col-md-3 mb-3">
            <a href="{{ route('booking.create') }}" class="card border-0 shadow-sm text-center p-3 h-100 bg-white action-card">
                <div class="p-3 bg-primary-light rounded-circle mx-auto mb-2 text-primary d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: #eef2ff;">
                    <i class="fas fa-plus fa-lg"></i>
                </div>
                <span class="font-weight-bold text-dark d-block">Booking Laundry</span>
                <small class="text-muted">Pesan layanan</small>
            </a>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <a href="{{ route('point.shop') }}" class="card border-0 shadow-sm text-center p-3 h-100 bg-white action-card">
                <div class="p-3 bg-warning-light rounded-circle mx-auto mb-2 text-warning d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: #fffbeb;">
                    <i class="fas fa-gift fa-lg"></i>
                </div>
                <span class="font-weight-bold text-dark d-block">Tukar Poin</span>
                <small class="text-muted">Gunakan hadiah</small>
            </a>
        </div>
        
        <div class="col-12 col-md-6 mb-3">
            @if(!Auth::user()->is_member)
            <div class="card border-0 shadow-sm p-4 h-100" style="background: #fdf2f2; border-left: 5px solid #f87171 !important;">
                <div class="d-flex align-items-center">
                    <div class="mr-4">
                        <div class="bg-white rounded-circle p-3 shadow-sm">
                            <i class="fas fa-crown fa-2x text-danger"></i>
                        </div>
                    </div>
                    <div>
                        <span class="font-weight-bold text-dark d-block h5 mb-1">Dapatkan Benefit VIP!</span>
                        <p class="text-muted small mb-2">Nikmati poin ganda setiap transaksi & proses cuci lebih cepat.</p>
                        <form action="{{ route('join.member') }}" method="POST">
                            @csrf
                            <button class="btn btn-danger btn-sm px-4 shadow-sm rounded-pill font-weight-bold">Daftar Member Gratis</button>
                        </form>
                    </div>
                </div>
            </div>
            @else
            <div class="card border-0 shadow-sm p-4 h-100 bg-white" style="border-left: 5px solid #10b981 !important;">
                <div class="d-flex align-items-center">
                    <div class="mr-4 text-success">
                        <div class="bg-light rounded-circle p-3">
                            <i class="fas fa-gem fa-2x"></i>
                        </div>
                    </div>
                    <div>
                        <span class="font-weight-bold text-dark d-block h5 mb-1">Status VIP Aktif</span>
                        <p class="text-muted small mb-0 text-success"><i class="fas fa-check-circle mr-1"></i> Kamu sedang menikmati layanan prioritas & bonus poin ganda.</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="font-weight-bold m-0 text-dark">Aktivitas Terakhir</h5>
                    <i class="fas fa-ellipsis-h text-muted"></i>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr class="small text-muted text-uppercase">
                                <th class="pl-4 py-3">Jenis Layanan</th>
                                <th class="py-3">Status</th>
                                <th class="pr-4 text-right py-3">Total Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                            <tr>
                                <td class="pl-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="mr-3 bg-light rounded p-2 text-primary" style="width: 35px; text-align: center;">
                                            <i class="fas fa-tshirt"></i>
                                        </div>
                                        <div>
                                            <span class="font-weight-bold d-block text-dark">{{ $trx->service->name }}</span>
                                            <small class="text-muted">{{ $trx->created_at->format('d M Y, H:i') }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span class="badge badge-pill py-2 px-3 
                                        {{ $trx->status == 'completed' ? 'badge-success' : 'badge-light border text-muted' }}">
                                        {{ strtoupper($trx->status) }}
                                    </span>
                                </td>
                                <td class="pr-4 text-right py-3">
                                    <span class="font-weight-bold text-dark">Rp {{ number_format($trx->total_price) }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <p class="text-muted m-0">Belum ada riwayat transaksi.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="font-weight-bold m-0 text-dark">Lacak Cucian</h5>
                </div>
                <div class="card-body">
                    @php $latest = $transactions->first(); @endphp
                    @if($latest && $latest->status != 'completed' && $latest->status != 'canceled')
                        <div class="alert alert-primary border-0 rounded-lg p-3 mb-4 shadow-sm" style="background: #eef2ff; color: #4f46e5;">
                            <small class="d-block mb-1 text-uppercase font-weight-bold" style="font-size: 10px;">Sedang Diproses:</small>
                            <span class="font-weight-bold">#{{ $latest->id }} - {{ $latest->service->name }}</span>
                        </div>
                        <div class="ml-2">
                            <div class="tracking-item {{ in_array($latest->status, ['booking','processing','completed']) ? 'active' : '' }}">
                                <span class="font-weight-bold d-block text-dark">Antrian Diterima</span>
                                <small class="text-muted">Pesanan masuk ke sistem kami.</small>
                            </div>
                            <div class="tracking-item {{ in_array($latest->status, ['processing','completed']) ? 'active' : '' }}">
                                <span class="font-weight-bold d-block text-dark">Sedang Dikerjakan</span>
                                <small class="text-muted">Pakaian sedang dicuci & disetrika.</small>
                            </div>
                            <div class="tracking-item {{ $latest->status == 'completed' ? 'active' : '' }}">
                                <span class="font-weight-bold d-block text-dark">Siap Diambil</span>
                                <small class="text-muted">Cucian sudah bersih dan siap kamu bawa pulang!</small>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3 text-light">
                                <i class="fas fa-box-open fa-4x"></i>
                            </div>
                            <p class="text-muted small">Tidak ada cucian yang sedang diproses.<br>Semua pakaianmu sudah bersih!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    /* Tambahan style khusus agar dashboard makin sleek */
    .action-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 20px !important;
    }
    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
        text-decoration: none;
    }
    .tracking-item.active::before {
        background: #4f46e5;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.2);
    }
    .tracking-item:not(.active) { opacity: 0.5; }
    .drop-shadow { filter: drop-shadow(0 10px 15px rgba(0,0,0,0.2)); }
</style>
@stop