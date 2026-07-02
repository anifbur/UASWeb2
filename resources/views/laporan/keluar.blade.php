@extends('layouts.app')
@section('title', 'Laporan Barang Keluar')
@section('page-title', 'Laporan Barang Keluar')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Laporan Keluar</li>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('laporan.keluar') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="No. transaksi, penerima..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto">
                <label class="form-label" style="font-size:.75rem;margin-bottom:2px;">Dari</label>
                <input type="date" name="tanggal_dari" class="form-control form-control-sm"
                       value="{{ request('tanggal_dari', now()->startOfMonth()->format('Y-m-d')) }}">
            </div>
            <div class="col-auto">
                <label class="form-label" style="font-size:.75rem;margin-bottom:2px;">Sampai</label>
                <input type="date" name="tanggal_sampai" class="form-control form-control-sm"
                       value="{{ request('tanggal_sampai', now()->format('Y-m-d')) }}">
            </div>
            <div class="col-auto d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if(request()->anyFilled(['search','tanggal_dari','tanggal_sampai']))
                <a href="{{ route('laporan.keluar') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </div>
            <div class="col-auto ms-auto d-flex gap-1">
                <a href="{{ route('laporan.export-keluar-excel') }}{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}"
                   class="btn btn-sm btn-success">
                    <i class="bi bi-file-earmark-excel me-1"></i>Excel
                </a>
                <a href="{{ route('laporan.export-keluar-pdf') }}{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}"
                   target="_blank" class="btn btn-sm btn-danger">
                    <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div class="fw-700 fs-4" style="font-weight:700;color:#3b82f6;">{{ $totalTransaksi }}</div>
            <div class="text-muted" style="font-size:.78rem;">Total Transaksi</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div class="fw-700 fs-4" style="font-weight:700;color:#ef4444;">{{ number_format($totalItem) }}</div>
            <div class="text-muted" style="font-size:.78rem;">Total Item Keluar</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div class="fw-700" style="font-weight:700;color:#f59e0b;font-size:1.1rem;">
                Rp {{ number_format($totalNilai, 0, ',', '.') }}
            </div>
            <div class="text-muted" style="font-size:.78rem;">Total Nilai Keluar</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div class="fw-700 fs-4" style="font-weight:700;color:#8b5cf6;">{{ $totalPenerima }}</div>
            <div class="text-muted" style="font-size:.78rem;">Penerima Unik</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-box-arrow-up me-2 text-danger"></i>Data Barang Keluar</span>
        <span class="badge bg-secondary">{{ $barangKeluars->total() }} transaksi</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Penerima</th>
                    <th>Departemen</th>
                    <th>Keperluan</th>
                    <th class="text-center">Jml Item</th>
                    <th class="text-center">Total Qty</th>
                    <th class="text-end">Total Nilai</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangKeluars as $i => $bk)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $barangKeluars->firstItem() + $i }}</td>
                    <td>
                        <a href="{{ route('barang-keluar.show', $bk->id) }}"
                           class="text-primary text-decoration-none fw-500" style="font-weight:500;font-size:.83rem;">
                            {{ $bk->no_transaksi }}
                        </a>
                    </td>
                    <td style="font-size:.83rem;">{{ $bk->tanggal_keluar->format('d/m/Y') }}</td>
                    <td style="font-size:.83rem;">{{ $bk->penerima ?: '-' }}</td>
                    <td class="text-muted" style="font-size:.8rem;">{{ $bk->departemen ?: '-' }}</td>
                    <td class="text-muted" style="font-size:.8rem;">{{ Str::limit($bk->keperluan, 25) ?: '-' }}</td>
                    <td class="text-center" style="font-size:.83rem;">{{ $bk->details->count() }}</td>
                    <td class="text-center" style="font-size:.83rem;">{{ $bk->details->sum('jumlah') }}</td>
                    <td class="text-end fw-500" style="font-weight:500;font-size:.83rem;">
                        Rp {{ number_format($bk->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        @php $c = ['disetujui'=>'success','pending'=>'warning','ditolak'=>'danger'][$bk->status]??'secondary'; @endphp
                        <span class="badge bg-{{ $c }}-subtle text-{{ $c }}" style="font-size:.7rem;">
                            {{ ucfirst($bk->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($barangKeluars->count())
            <tfoot>
                <tr class="table-light fw-600" style="font-weight:600;">
                    <td colspan="8" class="text-end">Total</td>
                    <td class="text-end text-primary">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
    @if($barangKeluars->hasPages())
    <div class="card-footer bg-white py-2">{{ $barangKeluars->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection