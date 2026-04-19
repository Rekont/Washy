@extends('adminlte::page')

@section('title', 'Kelola Layanan')

@section('content')
<div class="pt-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px;">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-4 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="font-weight-bold m-0 text-primary">Master Data Layanan</h4>
                <p class="text-muted small mb-0">Atur jenis jasa laundry dan harga per satuannya.</p>
            </div>
            <button class="btn btn-primary shadow-sm px-4 rounded-pill" data-toggle="modal" data-target="#modal-create">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Layanan
            </button>
        </div>
        
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="pl-4">Nama Layanan</th>
                        <th>Harga Satuan</th>
                        <th>Unit</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                    <tr>
                        <td class="pl-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-lg p-2 mr-3 text-primary shadow-sm" style="width: 40px; height: 40px; text-align: center;">
                                    <i class="fas fa-tshirt fa-lg"></i>
                                </div>
                                <span class="font-weight-bold text-dark">{{ $service->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="text-success font-weight-bold">Rp {{ number_format($service->price_per_kg) }}</span>
                        </td>
                        <td>
                            <span class="badge badge-pill badge-light border px-3 py-2">Per {{ strtoupper($service->unit) }}</span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-warning rounded-circle mr-1" data-toggle="modal" data-target="#modal-edit-{{ $service->id }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger rounded-circle" data-toggle="modal" data-target="#modal-delete-{{ $service->id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="modal-edit-{{ $service->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                                <div class="modal-header border-0">
                                    <h5 class="modal-title font-weight-bold">Edit Layanan</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Nama Layanan</label>
                                            <input type="text" name="name" class="form-control border-0 bg-light" value="{{ $service->name }}" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label class="small font-weight-bold">Harga Satuan</label>
                                                    <input type="number" name="price_per_kg" class="form-control border-0 bg-light" value="{{ $service->price_per_kg }}" required>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label class="small font-weight-bold">Unit (kg/pcs)</label>
                                                    <input type="text" name="unit" class="form-control border-0 bg-light" value="{{ $service->unit }}" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="submit" class="btn btn-warning btn-block rounded-pill font-weight-bold shadow-sm py-2">Update Layanan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="modal-delete-{{ $service->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                                <div class="modal-body text-center p-4">
                                    <div class="text-danger mb-3">
                                        <i class="fas fa-exclamation-circle fa-4x"></i>
                                    </div>
                                    <h5 class="font-weight-bold">Hapus Layanan?</h5>
                                    <p class="text-muted small">Data <strong>{{ $service->name }}</strong> akan dihapus permanen.</p>
                                    <div class="row mt-4">
                                        <div class="col-6">
                                            <button type="button" class="btn btn-light btn-block rounded-pill" data-dismiss="modal">Batal</button>
                                        </div>
                                        <div class="col-6">
                                            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-block rounded-pill shadow-sm">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada layanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-create" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0">
                <h5 class="modal-title font-weight-bold">Tambah Layanan Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.services.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="small font-weight-bold">Nama Layanan</label>
                        <input type="text" name="name" class="form-control border-0 bg-light" placeholder="Misal: Cuci Kering Setrika" required>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="small font-weight-bold">Harga Satuan</label>
                                <input type="number" name="price_per_kg" class="form-control border-0 bg-light" placeholder="6000" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="small font-weight-bold">Unit</label>
                                <input type="text" name="unit" class="form-control border-0 bg-light" placeholder="kg" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary btn-block rounded-pill font-weight-bold shadow-sm py-2">Simpan Layanan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop