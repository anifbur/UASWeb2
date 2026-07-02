@extends('layouts.app')
@section('title', 'Barang Keluar')
@section('page-title', 'Barang Keluar')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Barang Keluar</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('barang-keluar.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Input Barang Keluar
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('barang-keluar.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="No. transaksi, penerima..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto">
                <input type="date" name="tanggal_dari" class="form-control form-control-sm" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-auto">
                <input type="date" name="tanggal_sampai" class="form-control form-control-sm" value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if(request()->anyFilled(['search','tanggal_dari','tanggal_sampai']))
                <a href="{{ route('barang-keluar.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-box-arrow-up me-2 text-danger"></i>Daftar Barang Keluar</span>
        <span class="badge bg-secondary">{{ $barangKeluars->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Penerima</th>
                    <th>Keperluan</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Total</th>
                    <th>Input oleh</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangKeluars as $i => $bk)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $barangKeluars->firstItem() + $i }}</td>
                    <td>
                        <a href="{{ route('barang-keluar.show', $bk->id) }}"
                           class="text-primary fw-500 text-decoration-none" style="font-weight:500;font-size:.83rem;">
                            {{ $bk->no_transaksi }}
                        </a>
                    </td>
                    <td style="font-size:.83rem;">{{ $bk->tanggal_keluar->format('d/m/Y') }}</td>
                    <td style="font-size:.83rem;">
                        <div>{{ $bk->penerima ?: '-' }}</div>
                        @if($bk->departemen)<div class="text-muted" style="font-size:.72rem;">{{ $bk->departemen }}</div>@endif
                    </td>
                    <td class="text-muted" style="font-size:.8rem;">{{ Str::limit($bk->keperluan, 30) ?: '-' }}</td>
                    <td class="text-center">
                        @php $c = ['disetujui'=>'success','pending'=>'warning','ditolak'=>'danger'][$bk->status]??'secondary'; @endphp
                        <span class="badge bg-{{ $c }}-subtle text-{{ $c }}" style="font-size:.7rem;">
                            {{ ucfirst($bk->status) }}
                        </span>
                    </td>
                    <td class="text-end" style="font-size:.83rem;">Rp {{ number_format($bk->total_harga, 0, ',', '.') }}</td>
                    <td class="text-muted" style="font-size:.8rem;">{{ $bk->user->name }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('barang-keluar.show', $bk->id) }}"
                               class="btn btn-sm btn-outline-info py-0 px-2">
                                <i class="bi bi-eye" style="font-size:.8rem;"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                            <form action="{{ route('barang-keluar.destroy', $bk->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus transaksi ini? Stok akan dikembalikan.')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger py-0 px-2">
                                    <i class="bi bi-trash" style="font-size:.8rem;"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($barangKeluars->hasPages())
    <div class="card-footer bg-white py-2">{{ $barangKeluars->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection