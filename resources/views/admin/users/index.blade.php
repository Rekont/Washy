@extends('adminlte::page')

@section('title', 'Manajemen Pelanggan')

@section('content')
<div class="pt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-gradient-primary">
                <div class="d-flex align-items-center">
                    <div class="bg-white-50 rounded-circle p-3 mr-3" style="background: rgba(255,255,255,0.2);">
                        <i class="fas fa-users fa-2x text-white"></i>
                    </div>
                    <div>
                        <span class="text-white opacity-75 d-block">Total Pelanggan</span>
                        <h3 class="text-white font-weight-bold mb-0">{{ $users->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-gradient-success">
                <div class="d-flex align-items-center">
                    <div class="bg-white-50 rounded-circle p-3 mr-3" style="background: rgba(255,255,255,0.2);">
                        <i class="fas fa-crown fa-2x text-white"></i>
                    </div>
                    <div>
                        <span class="text-white opacity-75 d-block">Member VIP</span>
                        <h3 class="text-white font-weight-bold mb-0">{{ $users->where('is_member', true)->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-gradient-warning">
                <div class="d-flex align-items-center">
                    <div class="bg-white-50 rounded-circle p-3 mr-3" style="background: rgba(255,255,255,0.2);">
                        <i class="fas fa-coins fa-2x text-white"></i>
                    </div>
                    <div>
                        <span class="text-white opacity-75 d-block">Poin Beredar</span>
                        <h3 class="text-white font-weight-bold mb-0">{{ number_format($users->sum('points')) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-4">
            <h4 class="font-weight-bold m-0 text-dark">Daftar Pelanggan</h4>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="pl-4">Profil Pelanggan</th>
                        <th>Status</th>
                        <th>Saldo Poin</th>
                        <th>Tanggal Gabung</th>
                        <th class="text-center">Opsi Member</th>
                        <th class="text-center">Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="pl-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-secondary rounded-circle mr-3 d-flex align-items-center justify-content-center text-white font-weight-bold shadow-sm" style="width: 45px; height: 45px;">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <span class="d-block font-weight-bold text-dark">{{ $user->name }}</span>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($user->is_member)
                                <span class="badge badge-warning px-3 py-2 rounded-pill"><i class="fas fa-crown mr-1"></i> VIP MEMBER</span>
                            @else
                                <span class="badge badge-light border px-3 py-2 rounded-pill">REGULAR</span>
                            @endif
                        </td>
                        <td>
                            <span class="font-weight-bold text-orange"><i class="fas fa-coins mr-1"></i> {{ number_format($user->points) }}</span>
                        </td>
                        <td><small class="text-muted">{{ $user->created_at->format('d M Y') }}</small></td>
                        <td class="text-center">
                            <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn {{ $user->is_member ? 'btn-outline-danger' : 'btn-outline-success' }} btn-sm rounded-pill px-3">
                                    {{ $user->is_member ? 'Hapus VIP' : 'Jadikan VIP' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-light btn-sm rounded-circle text-danger" data-toggle="modal" data-target="#modal-delete-{{ $user->id }}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="modal-delete-{{ $user->id }}">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                                <div class="modal-body text-center p-4">
                                    <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                                    <h5 class="font-weight-bold">Hapus Pelanggan?</h5>
                                    <p class="text-muted small">Akun <strong>{{ $user->name }}</strong> akan dihapus permanen.</p>
                                    <div class="row mt-4">
                                        <div class="col-6">
                                            <button type="button" class="btn btn-light btn-block rounded-pill" data-dismiss="modal">Batal</button>
                                        </div>
                                        <div class="col-6">
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-block rounded-pill shadow-sm">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @empty
                    <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada pelanggan terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    .bg-gradient-primary { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); }
    .bg-gradient-success { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .bg-gradient-warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .text-orange { color: #f59e0b; }
    .table td, .table th { vertical-align: middle !important; }
</style>
@stop