@extends('layouts.app')
@section('title', 'Audit Trail')
@section('page-title', 'Audit Trail / Log Aktivitas')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Audit Trail</li>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('audit-trail.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari aktivitas..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto">
                <select name="log_name" class="form-select form-select-sm">
                    <option value="">Semua Modul</option>
                    @foreach($logNames as $log)
                    <option value="{{ $log }}" {{ request('log_name') === $log ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $log)) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">Semua User</option>
                    @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                        {{ $u->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <input type="date" name="tanggal_dari" class="form-control form-control-sm" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-auto">
                <input type="date" name="tanggal_sampai" class="form-control form-control-sm" value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if(request()->anyFilled(['search','log_name','user_id','tanggal_dari','tanggal_sampai']))
                <a href="{{ route('audit-trail.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Aktivitas Sistem</span>
        <span class="badge bg-secondary">{{ $activities->total() }} log</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Modul</th>
                    <th>Aktivitas</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $i => $act)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $activities->firstItem() + $i }}</td>
                    <td style="font-size:.8rem;">
                        {{ $act->created_at->format('d/m/Y H:i') }}
                        <div class="text-muted" style="font-size:.7rem;">{{ $act->created_at->diffForHumans() }}</div>
                    </td>
                    <td style="font-size:.83rem;">
                        @if($act->causer)
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:26px;height:26px;background:#e0e7ff;border-radius:50%;
                                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <span style="font-size:.65rem;font-weight:600;color:#4338ca;">
                                        {{ strtoupper(substr($act->causer->name, 0, 2)) }}
                                    </span>
                                </div>
                                {{ $act->causer->name }}
                            </div>
                        @else
                            <span class="text-muted">System</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border" style="font-size:.7rem;">
                            {{ ucfirst(str_replace('_', ' ', $act->log_name)) }}
                        </span>
                    </td>
                    <td style="font-size:.83rem;">
                        @php
                            $eventColor = ['created' => 'success', 'updated' => 'warning', 'deleted' => 'danger'][$act->event] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $eventColor }}-subtle text-{{ $eventColor }}" style="font-size:.68rem;">
                            {{ ucfirst($act->event ?? '-') }}
                        </span>
                        {{ $act->description }}
                    </td>
                    <td class="text-center">
                        <a href="{{ route('audit-trail.show', $act->id) }}"
                           class="btn btn-sm btn-outline-info py-0 px-2">
                            <i class="bi bi-eye" style="font-size:.8rem;"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada aktivitas tercatat
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($activities->hasPages())
    <div class="card-footer bg-white py-2">{{ $activities->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection