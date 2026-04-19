@extends('adminlte::page')

@section('title', 'Pilih Layanan')

@section('content')
<div class="container-fluid pt-5 pb-5 fade-in-up">
    <div class="text-center mb-5">
        <h1 class="font-weight-bold text-dark">Layanan Terbaik Untukmu ✨</h1>
        <p class="text-muted mx-auto" style="max-width: 600px;">
            Pilih paket layanan yang sesuai dengan kebutuhan pakaianmu. Setelah memilih, silakan bawa pakaianmu langsung ke outlet kami untuk diproses.
        </p>
    </div>

    <div class="row justify-content-center">
        @foreach($services as $service)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 p-4 border-0 shadow-hover text-center position-relative overflow-hidden" style="border-radius: 25px !important;">
                
                <div class="position-absolute" style="top:0; left:0; right:0; height: 6px; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);"></div>

                <div class="mb-4 mt-2">
                    <div class="d-inline-block p-4 rounded-circle shadow-sm" style="background: #f0f7ff; color: #4f46e5;">
                        @php
                            $icon = 'fa-tshirt';
                            if(str_contains(strtolower($service->name), 'setrika')) $icon = 'fa-iron'; 
                            if(str_contains(strtolower($service->name), 'ekspres') || str_contains(strtolower($service->name), 'kilat')) $icon = 'fa-bolt';
                            if(str_contains(strtolower($service->name), 'selimut') || str_contains(strtolower($service->name), 'bed')) $icon = 'fa-bed';
                        @endphp
                        <i class="fas {{ $icon }} fa-3x"></i>
                    </div>
                </div>

                <h4 class="font-weight-bold text-dark mb-1">{{ $service->name }}</h4>
                <small class="text-muted d-block mb-3">Pengerjaan profesional & wangi</small>
                
                <div class="my-4 py-3 bg-light rounded-pill">
                    <span class="h2 font-weight-bold text-primary mb-0">Rp {{ number_format($service->price_per_kg) }}</span>
                    <span class="text-muted">/{{ $service->unit }}</span>
                </div>

                <ul class="list-unstyled text-left mb-4 px-3">
                    <li class="mb-2"><i class="fas fa-check-circle text-success mr-2"></i> Pembersihan Mendalam</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success mr-2"></i> Parfum Premium</li>
                    <li><i class="fas fa-check-circle text-success mr-2"></i> Packing Rapi</li>
                </ul>

                <button class="btn btn-primary btn-block btn-lg mt-auto shadow-sm rounded-pill font-weight-bold py-3" 
                        onclick="setService('{{ $service->id }}', '{{ $service->name }}')"
                        data-toggle="modal" data-target="#modal-booking">
                    Pilih Layanan <i class="fas fa-chevron-right ml-2"></i>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="modal fade" id="modal-booking" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 25px !important;">
            <div class="modal-body p-5 text-center">
                <div class="mb-4 text-primary">
                    <i class="fas fa-clipboard-check fa-4x opacity-50"></i>
                </div>
                
                <h3 class="font-weight-bold">Konfirmasi Booking</h3>
                <p class="text-muted mb-4">Layanan yang dipilih:</p>
                
                <div class="p-3 bg-light rounded-lg mb-4">
                    <h4 class="font-weight-bold text-primary m-0" id="service_name_display">-</h4>
                </div>

                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="service_id" id="service_id_input">
                    
                    <div class="form-group text-left mb-4">
                        <label class="small font-weight-bold text-dark ml-2">Gunakan Voucher (Jika ada)</label>
                        <select name="user_voucher_id" class="form-control border-0 bg-light rounded-pill shadow-sm px-3" style="height: 50px;">
                            <option value="">-- Tanpa Voucher --</option>
                            @foreach(Auth::user()->vouchers()->where('is_used', false)->get() as $v)
                                <option value="{{ $v->id }}">🎁 {{ $v->name }} (-Rp {{ number_format($v->discount_value) }})</option>
                            @endforeach
                        </select>
                        <small class="text-muted ml-2 mt-1 d-block italic">*Voucher didapatkan dari penukaran poin.</small>
                    </div>

                    <div class="alert alert-warning border-0 small text-left mb-4" style="border-radius: 15px;">
                        <i class="fas fa-info-circle mr-2"></i> <strong>Penting:</strong> Bawa pakaian ke outlet setelah konfirmasi. Total harga akan dihitung admin setelah penimbangan berat.
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <button type="button" class="btn btn-light btn-block py-3 rounded-pill" data-dismiss="modal">Batal</button>
                        </div>
                        <div class="col-6">
                            <button type="submit" class="btn btn-primary btn-block py-3 shadow rounded-pill font-weight-bold">Konfirmasi</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    .shadow-hover {
        transition: all 0.3s ease;
    }
    .shadow-hover:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }
    .bg-light {
        background-color: #f8fafc !important;
    }
    .rounded-pill {
        border-radius: 50px !important;
    }
    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.1) !important;
        background-color: #fff !important;
    }
</style>
@stop

@section('js')
<script>
    function setService(id, name) {
        document.getElementById('service_id_input').value = id;
        document.getElementById('service_name_display').innerText = name;
    }
</script>
@stop