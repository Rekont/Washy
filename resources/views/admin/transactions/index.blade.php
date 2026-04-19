@extends('adminlte::page')

@section('title', 'Manajemen Transaksi')

@section('content')
<div class="pt-4">
    <div class="card border-0 shadow-sm text-sm">
        <div class="card-header bg-white border-0 py-4 d-flex justify-content-between align-items-center">
            <h4 class="font-weight-bold m-0 text-primary">Manajemen Transaksi Laundry</h4>
            <div class="badge badge-light p-2 border">Total: {{ $transactions->count() }} Order</div>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="pl-4">Pelanggan</th>
                        <th>Layanan</th>
                        <th>Status</th>
                        <th>Berat/Jumlah</th>
                        <th>Tagihan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $trx)
                    <tr>
                        <td class="pl-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-circle mr-3 d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px; font-weight: bold;">
                                    {{ substr($trx->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <span class="d-block font-weight-bold">{{ $trx->user->name }}</span>
                                    <small class="text-muted">{{ $trx->user->is_member ? '⭐ VIP' : 'Regular' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $trx->service->name }}</td>
                        <td>
                            <span class="badge badge-pill py-2 px-3" style="background: #f1f5f9; color: #475569;">
                                <i class="fas fa-circle mr-1 {{ $trx->status == 'completed' ? 'text-success' : 'text-primary' }} small"></i> 
                                {{ strtoupper($trx->status) }}
                            </span>
                        </td>
                        <td><strong>{{ $trx->weight }}</strong> {{ $trx->service->unit }}</td>
                        <td>
                            <span class="text-success font-weight-bold">Rp {{ number_format($trx->total_price) }}</span>
                            @if($trx->user_voucher_id)
                                <br><span class="badge badge-danger" style="font-size: 10px;">VOUCHER AKTIF</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-outline-primary btn-sm rounded-circle shadow-sm" data-toggle="modal" data-target="#modal-process-{{ $trx->id }}">
                                <i class="fas fa-cog"></i>
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="modal-process-{{ $trx->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                                <div class="modal-header border-0">
                                    <h5 class="modal-title font-weight-bold">Update Transaksi #{{ $trx->id }}</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="{{ route('admin.transactions.update', $trx->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="bg-light p-3 rounded mb-3 border">
                                            <small class="text-muted d-block">Layanan: <strong>{{ $trx->service->name }}</strong></small>
                                            <small class="text-muted d-block">Harga: <strong>Rp {{ number_format($trx->service->price_per_kg) }}</strong>/{{ $trx->service->unit }}</small>
                                        </div>

                                        @if($trx->user_voucher_id)
                                        <div class="alert alert-warning border-0 shadow-sm mb-3" style="border-radius: 12px; background-color: #fff9e6;">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-ticket-alt fa-2x mr-3 text-warning"></i>
                                                <div>
                                                    <small class="d-block font-weight-bold text-uppercase">Voucher Digunakan:</small>
                                                    <span class="font-weight-bold">{{ $trx->voucher->name }}</span>
                                                    <span class="badge badge-danger ml-1">- Rp {{ number_format($trx->voucher->discount_value) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        <div class="form-group">
                                            <label class="small font-weight-bold">Berat / Jumlah ({{ $trx->service->unit }})</label>
                                            <input type="number" step="0.1" name="weight" class="form-control form-control-lg border-0 shadow-sm bg-light" 
                                                   id="weight-{{ $trx->id }}" value="{{ $trx->weight }}" required
                                                   oninput="calculateTotal({{ $trx->id }}, {{ $trx->service->price_per_kg }}, {{ $trx->voucher->discount_value ?? 0 }})">
                                        </div>

                                        <div class="form-group">
                                            <label class="small font-weight-bold">Estimasi Tagihan (Otomatis)</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white border-0 shadow-sm">Rp</span>
                                                </div>
                                                <input type="text" class="form-control form-control-lg border-0 shadow-sm bg-white font-weight-bold text-success" 
                                                       id="total-{{ $trx->id }}" value="{{ number_format($trx->total_price) }}" readonly>
                                            </div>
                                            @if($trx->user_voucher_id)
                                                <small class="text-muted mt-1 d-block font-italic">*Tagihan sudah dikurangi nilai voucher.</small>
                                            @endif
                                        </div>

                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label class="small font-weight-bold">Status Laundry</label>
                                                    <select name="status" class="form-control border-0 shadow-sm bg-light">
                                                        <option value="booking" {{ $trx->status == 'booking' ? 'selected' : '' }}>Booking</option>
                                                        <option value="processing" {{ $trx->status == 'processing' ? 'selected' : '' }}>Proses</option>
                                                        <option value="completed" {{ $trx->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                                        <option value="canceled" {{ $trx->status == 'canceled' ? 'selected' : '' }}>Batal</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label class="small font-weight-bold">Pembayaran</label>
                                                    <select name="payment_status" class="form-control border-0 shadow-sm bg-light">
                                                        <option value="unpaid" {{ $trx->payment_status == 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                                                        <option value="paid" {{ $trx->payment_status == 'paid' ? 'selected' : '' }}>Lunas</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-light rounded-pill px-4 font-weight-bold" data-dismiss="modal">Tutup</button>
                                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow font-weight-bold">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    function calculateTotal(id, pricePerUnit, discount) {
        let weightInput = document.getElementById('weight-' + id).value;
        let weight = parseFloat(weightInput) || 0;
        
        // Rumus: (Berat * Harga) - Diskon
        let total = (weight * pricePerUnit) - discount;

        // Jangan biarkan total jadi minus
        if (total < 0) total = 0;

        // Tampilkan hasil format ribuan Indonesia
        document.getElementById('total-' + id).value = total.toLocaleString('id-ID');
    }
</script>
@stop