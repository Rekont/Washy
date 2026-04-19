@extends('adminlte::page')

@section('title', 'Voucher Saya')

@section('content')
<div class="container-fluid pt-4 fade-in-up">
    <div class="mb-4">
        <h2 class="font-weight-bold text-dark">Voucher Saya 🎟️</h2>
        <p class="text-muted">Gunakan voucher ini saat melakukan booking untuk mendapatkan potongan harga.</p>
    </div>

    <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active rounded-pill px-4" id="active-tab" data-toggle="pill" href="#active" role="tab">Tersedia ({{ $activeVouchers->count() }})</a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill px-4" id="history-tab" data-toggle="pill" href="#history" role="tab">Riwayat</a>
        </li>
    </ul>

    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="active" role="tabpanel">
            <div class="row">
                @forelse($activeVouchers as $voucher)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="coupon-card shadow-sm">
                        <div class="coupon-left bg-gradient-primary">
                            <i class="fas fa-ticket-alt fa-2x"></i>
                        </div>
                        <div class="coupon-main bg-white">
                            <h5 class="font-weight-bold mb-1 text-truncate" title="{{ $voucher->name }}">{{ $voucher->name }}</h5>
                            <h4 class="text-primary font-weight-bold mb-2">Rp {{ number_format($voucher->discount_value) }}</h4>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted"><i class="far fa-calendar-alt mr-1"></i> Didapat: {{ $voucher->created_at->format('d M Y') }}</small>
                                <a href="{{ route('booking.create') }}" class="btn btn-xs btn-primary rounded-pill px-3">Pakai</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" width="100" class="opacity-50 mb-3">
                    <p class="text-muted">Kamu belum memiliki voucher aktif. Tukarkan poinmu di Point Shop!</p>
                </div>
                @endforelse
            </div>
        </div>

        <div class="tab-pane fade" id="history" role="tabpanel">
            <div class="row">
                @forelse($usedVouchers as $voucher)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="coupon-card used shadow-sm">
                        <div class="coupon-left bg-secondary">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                        <div class="coupon-main bg-white">
                            <h5 class="font-weight-bold mb-1 text-muted">{{ $voucher->name }}</h5>
                            <h4 class="text-secondary font-weight-bold mb-2">Rp {{ number_format($voucher->discount_value) }}</h4>
                            <small class="text-muted d-block mt-3 italic">Terpakai pada: {{ $voucher->updated_at->format('d M Y') }}</small>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted font-italic">Belum ada riwayat penggunaan voucher.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    /* DESAIN KUPON MODERN */
    .coupon-card {
        display: flex;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
    }

    .coupon-left {
        width: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        position: relative;
    }

    /* Efek Gerigi Sobekan */
    .coupon-left::after {
        content: "";
        position: absolute;
        right: -5px;
        top: 0;
        bottom: 0;
        width: 10px;
        background-image: radial-gradient(circle at 10px 10px, transparent 0, transparent 5px, white 5px, white 10px);
        background-size: 10px 15px;
    }

    .coupon-main {
        flex: 1;
        padding: 20px;
        border: 1px solid #eee;
        border-left: none;
        border-radius: 0 15px 15px 0;
    }

    .coupon-card.used {
        opacity: 0.7;
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    }

    .nav-pills .nav-link.active {
        background: #4f46e5;
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
    }
</style>
@stop