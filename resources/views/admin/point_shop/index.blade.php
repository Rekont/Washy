@extends('adminlte::page')

@section('title', 'Kelola Point Shop')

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

    <div class="card border-0 shadow-sm border-top-purple">
        <div class="card-header bg-white border-0 py-4 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="font-weight-bold m-0 text-purple"><i class="fas fa-gift mr-2"></i> Katalog Hadiah Poin</h4>
                <p class="text-muted small mb-0">Barang-barang ini akan muncul di aplikasi pelanggan.</p>
            </div>
            <button class="btn btn-purple bg-purple text-white shadow-sm px-4 rounded-pill font-weight-bold" data-toggle="modal" data-target="#modal-create">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Barang
            </button>
        </div>
        
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="pl-4">Barang</th>
                        <th>Harga Poin</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr>
                        <td class="pl-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-purple-light rounded-lg p-2 mr-3" style="width: 40px; height: 40px; text-align: center;">
                                    <i class="fas fa-box-open text-purple"></i>
                                </div>
                                <div>
                                    <span class="font-weight-bold d-block text-dark">{{ $item->name }}</span>
                                    <small class="text-muted">{{ Str::limit($item->description, 40) }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="badge badge-warning px-3 py-2 text-dark font-weight-bold" style="border-radius: 10px;">
                                <i class="fas fa-coins mr-1 text-orange"></i> {{ $item->points_required }} Pts
                            </div>
                        </td>
                        <td>
                            <span class="font-weight-bold {{ $item->stock < 5 ? 'text-danger' : 'text-dark' }}">
                                {{ $item->stock }} <small>Unit</small>
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-warning rounded-circle mr-1" data-toggle="modal" data-target="#modal-edit-{{ $item->id }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger rounded-circle" data-toggle="modal" data-target="#modal-delete-{{ $item->id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="modal-edit-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                                <div class="modal-header border-0">
                                    <h5 class="modal-title font-weight-bold text-purple">Edit Barang Hadiah</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="{{ route('admin.point-shop.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Nama Barang</label>
                                            <input type="text" name="name" class="form-control border-0 bg-light" value="{{ $item->name }}" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label class="small font-weight-bold">Harga (Poin)</label>
                                                    <input type="number" name="points_required" class="form-control border-0 bg-light" value="{{ $item->points_required }}" required>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label class="small font-weight-bold">Stok Barang</label>
                                                    <input type="number" name="stock" class="form-control border-0 bg-light" value="{{ $item->stock }}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Deskripsi</label>
                                            <textarea name="description" class="form-control border-0 bg-light" rows="2">{{ $item->description }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="submit" class="btn btn-purple bg-purple text-white btn-block rounded-pill font-weight-bold shadow-sm py-2">Update Barang</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="modal-delete-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                                <div class="modal-body text-center p-4">
                                    <div class="text-danger mb-3">
                                        <i class="fas fa-trash-alt fa-4x"></i>
                                    </div>
                                    <h5 class="font-weight-bold">Hapus Barang?</h5>
                                    <p class="text-muted small"><strong>{{ $item->name }}</strong> tidak akan tersedia lagi untuk pelanggan.</p>
                                    <div class="row mt-4">
                                        <div class="col-6">
                                            <button type="button" class="btn btn-light btn-block rounded-pill" data-dismiss="modal">Batal</button>
                                        </div>
                                        <div class="col-6">
                                            <form action="{{ route('admin.point-shop.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-block rounded-pill shadow-sm">Ya, Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr><td colspan="4" class="text-center py-5 text-muted font-italic">Katalog kosong. Belum ada hadiah yang ditambahkan.</td></tr>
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
                <h5 class="modal-title font-weight-bold text-purple">Tambah Barang Hadiah Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.point-shop.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="small font-weight-bold">Nama Barang</label>
                        <input type="text" name="name" class="form-control border-0 bg-light" placeholder="Contoh: Deterjen Wangi 1L" required>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="small font-weight-bold">Harga (Poin)</label>
                                <input type="number" name="points_required" class="form-control border-0 bg-light" placeholder="50" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="small font-weight-bold">Stok Awal</label>
                                <input type="number" name="stock" class="form-control border-0 bg-light" placeholder="10" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold">Deskripsi</label>
                        <textarea name="description" class="form-control border-0 bg-light" rows="2" placeholder="Jelaskan detail hadiah di sini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-purple bg-purple text-white btn-block rounded-pill font-weight-bold shadow-sm py-2">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    .text-purple { color: #6f42c1; }
    .bg-purple { background-color: #6f42c1; }
    .bg-purple-light { background-color: #f3f0ff; }
    .border-top-purple { border-top: 4px solid #6f42c1 !important; }
    .text-orange { color: #fd7e14; }
    
    /* Memperbaiki alignment tabel */
    .table td, .table th { vertical-align: middle !important; }
</style>
@stop