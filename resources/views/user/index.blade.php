@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('page-title', 'Kelola Pengguna')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Pengguna</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('user.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama, email..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto">
                <select name="role" class="form-select form-select-sm">
                    <option value="">Semua Role</option>
                    <option value="admin"   {{ request('role') === 'admin'   ? 'selected' : '' }}>Admin</option>
                    <option value="petugas" {{ request('role') === 'petugas' ? 'selected' : '' }}>Petugas</option>
                </select>
            </div>
            <div class="col-auto">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="aktif"    {{ request('status') === 'aktif'    ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if(request()->anyFilled(['search','role','status']))
                <a href="{{ route('user.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people me-2 text-primary"></i>Daftar Pengguna</span>
        <span class="badge bg-secondary">{{ $users->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th class="text-center">Role</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Dibuat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $users->firstItem() + $i }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;background:#e0e7ff;border-radius:50%;
                                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <span style="font-size:.75rem;font-weight:600;color:#4338ca;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </span>
                            </div>
                            <div>
                                <div class="fw-500" style="font-weight:500;font-size:.875rem;">
                                    {{ $user->name }}
                                    @if($user->id === auth()->id())
                                    <span class="badge bg-primary ms-1" style="font-size:.65rem;">Anda</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:.83rem;">{{ $user->email }}</td>
                    <td class="text-muted" style="font-size:.83rem;">{{ $user->phone ?: '-' }}</td>
                    <td class="text-center">
                        @if($user->role === 'admin')
                            <span class="badge" style="background:#ede9fe;color:#5b21b6;font-size:.72rem;">Admin</span>
                        @else
                            <span class="badge" style="background:#e0f2fe;color:#0369a1;font-size:.72rem;">Petugas</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($user->is_active)
                            <span class="badge" style="background:#d1fae5;color:#065f46;font-size:.72rem;">Aktif</span>
                        @else
                            <span class="badge" style="background:#fee2e2;color:#991b1b;font-size:.72rem;">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center text-muted" style="font-size:.78rem;">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('user.edit', $user->id) }}"
                               class="btn btn-sm btn-outline-primary py-0 px-2" title="Edit">
                                <i class="bi bi-pencil" style="font-size:.8rem;"></i>
                            </a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('user.toggle-status', $user->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm py-0 px-2
                                    {{ $user->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                    title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="bi bi-{{ $user->is_active ? 'slash-circle' : 'check-circle' }}"
                                       style="font-size:.8rem;"></i>
                                </button>
                            </form>
                            <form action="{{ route('user.destroy', $user->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger py-0 px-2" title="Hapus">
                                    <i class="bi bi-trash" style="font-size:.8rem;"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data pengguna
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-white py-2">{{ $users->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection