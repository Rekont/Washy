@extends('adminlte::page')

@section('title', 'Point Shop Rewards')

@section('content')
<div class="container-fluid pt-4 fade-in-up">
    
    <div class="card border-0 mb-4 overflow-hidden shadow-lg" style="border-radius: 25px !important; background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
        <div class="card-body p-4 p-md-5 position-relative">
            <div class="position-absolute" style="right: -20px; top: -20px; opacity: 0.1; transform: rotate(15deg);">
                <i class="fas fa-gift fa-10x text-white"></i>
            </div>
            
            <div class="row align-items-center position-relative">
                <div class="col-md-7 text-white">
                    <h1 class="font-weight-bold mb-2">Reward Center 🎁</h1>
                    <p class="lead opacity-75 mb-4">Tukarkan koin laundry milikmu dengan berbagai hadiah spesial dan voucher menarik.</p>
                    
                    <div class="d-inline-flex align-items-center p-3 glass-card text-white">
                        <div class="mr-3">
                            <i class="fas fa-coins fa-2x text-warning"></i>
                        </div>
                        <div>
                            <small class="d-block opacity-75 font-weight-bold text-uppercase" style="font-size: 10px; letter-spacing: 1px;">Saldo Koin Kamu</small>
                            <span class="h3 font-weight-bold mb-0">{{ Auth::user()->points }} <small style="font-size: 14px;">Koin</small></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-pill px-4 fade-in-up">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-pill px-4 fade-in-up">
            <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
        </div>
    @endif

    <div class="row">
        @forelse($items as $item)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-hover item-card overflow-hidden" style="border-radius: 20px !important;">
                
                <div class="item-image-wrapper py-5 text-center position-relative" style="background: #fff9f0;">
                    <div class="d-inline-block p-4 rounded-circle bg-white shadow-sm mb-2">
                        <i class="fas fa-gift fa-4x text-warning"></i>
                    </div>
                    
                    @if($item->stock <= 0)
                        <div class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center" style="top:0; left:0; background: rgba(255,255,255,0.7); backdrop-filter: blur(2px);">
                            <span class="badge badge-danger px-3 py-2 rounded-pill shadow">HABIS</span>
                        </div>
                    @elseif($item->stock <= 5)
                        <span class="position-absolute badge badge-danger px-2 py-1" style="top: 15px; right: 15px; border-radius: 8px; font-size: 10px;">
                            <i class="fas fa-fire mr-1"></i> STOK TERBATAS
                        </span>
                    @endif
                </div>

                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h4 class="font-weight-bold text-dark mb-0">{{ $item->name }}</h4>
                        <span class="text-primary font-weight-bold">{{ $item->points_required }} <small>Pts</small></span>
                    </div>
                    <p class="text-muted small mb-4" style="min-height: 40px;">{{ $item->description ?? 'Tukarkan poinmu untuk mendapatkan item ini secara gratis.' }}</p>
                    
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-muted font-weight-bold">Ketersediaan</small>
                            <small class="text-dark font-weight-bold">{{ $item->stock }} Unit</small>
                        </div>
                        <div class="progress" style="height: 6px; border-radius: 10px; background: #eee;">
                            <div class="progress-bar bg-warning" style="width: {{ ($item->stock > 0) ? '70%' : '0%' }}; border-radius: 10px;"></div>
                        </div>
                    </div>

                    @if($item->stock <= 0)
                        <button class="btn btn-light btn-block disabled py-3 rounded-pill text-muted">Stok Kosong</button>
                    @elseif(Auth::user()->points < $item->points_required)
                        <div class="text-center p-2 rounded-lg" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                            <small class="text-muted d-block mb-1">Butuh <strong>{{ $item->points_required - Auth::user()->points }}</strong> koin lagi</small>
                            <button class="btn btn-secondary btn-block btn-sm rounded-pill py-2" disabled>Koin Belum Cukup</button>
                        </div>
                    @else
                        <button class="btn btn-warning btn-block text-white font-weight-bold shadow-sm py-3 rounded-pill btn-redeem" 
                                data-toggle="modal" data-target="#modal-redeem-{{ $item->id }}">
                            Tukar Sekarang <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-redeem-{{ $item->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 25px !important;">
                    <div class="modal-body p-5 text-center">
                        <div class="mb-4">
                            <div class="d-inline-block p-4 rounded-circle bg-light">
                                <i class="fas fa-shopping-cart fa-3x text-warning opacity-50"></i>
                            </div>
                        </div>
                        <h3 class="font-weight-bold text-dark">Konfirmasi Tukar</h3>
                        <p class="text-muted mb-4 px-4">Kamu akan menukarkan <strong>{{ $item->points_required }} koin</strong> untuk 1 unit <strong>{{ $item->name }}</strong>.</p>
                        
                        <div class="card bg-light border-0 rounded-lg p-3 mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">Sisa Koin Nanti:</span>
                                <span class="font-weight-bold text-primary h5 mb-0">{{ Auth::user()->points - $item->points_required }} <small>Pts</small></span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <button type="button" class="btn btn-light btn-block py-3 rounded-pill" data-dismiss="modal">Batal</button>
                            </div>
                            <div class="col-6">
                                <form action="{{ route('point.redeem', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-block py-3 text-white font-weight-bold shadow rounded-pill" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">Ya, Tukar!</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="mb-4">
                <i class="fas fa-store-slash fa-5x text-light"></i>
            </div>
            <h4 class="text-muted">Katalog hadiah sedang kosong.</h4>
            <p class="text-muted">Cek kembali beberapa saat lagi untuk update hadiah terbaru!</p>
        </div>
        @endforelse
    </div>
</div>
@stop

@section('css')
<style>
    /* Custom Styling for Point Shop */
    .item-card {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .shadow-hover:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }
    .btn-redeem {
        background: linear-gradient(135deg, #f59e0b 0%, #f59e0b 100%);
        border: none;
        transition: all 0.3s;
    }
    .btn-redeem:hover {
        background: linear-gradient(135deg, #d97706 0%, #d97706 100%);
        box-shadow: 0 8px 15px rgba(245, 158, 11, 0.3) !important;
    }
    .bg-white-50 {
        background-color: rgba(255, 255, 255, 0.15);
    }
    .item-image-wrapper i {
        transition: transform 0.5s ease;
    }
    .item-card:hover .item-image-wrapper i {
        transform: scale(1.1) rotate(5deg);
    }
</style>
@stop