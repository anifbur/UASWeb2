@extends('layouts.app')
@section('title', 'Laporan Barang Masuk')
@section('page-title', 'Laporan Barang Masuk')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Laporan Masuk</li>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('laporan.masuk') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="No. transaksi..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto">
                <select name="supplier_id" class="form-select form-select-sm">
                    <option value="">Semua Supplier</option>
                    @foreach($suppliers as $sup)
                    <option value="{{ $sup->id }}" {{ request('supplier_id') == $sup->id ? 'selected' : '' }}>
                        {{ $sup->nama_supplier }}
                    </option>
                    @endforeach
                </select>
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
                @if(request()->anyFilled(['search','supplier_id','tanggal_dari','tanggal_sampai']))
                <a href="{{ route('laporan.masuk') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </div>
            <div class="col-auto ms-auto d-flex gap-1">
                <a href="{{ route('laporan.export-masuk-excel') }}{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}"
                   class="btn btn-sm btn-success">
                    <i class="bi bi-file-earmark-excel me-1"></i>Excel
                </a>
                <a href="{{ route('laporan.export-masuk-pdf') }}{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}"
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
            <div class="fw-700 fs-4" style="font-weight:700;color:#10b981;">{{ number_format($totalItem) }}</div>
            <div class="text-muted" style="font-size:.78rem;">Total Item Masuk</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div class="fw-700" style="font-weight:700;color:#f59e0b;font-size:1.1rem;">
                Rp {{ number_format($totalNilai, 0, ',', '.') }}
            </div>
            <div class="text-muted" style="font-size:.78rem;">Total Nilai</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div class="fw-700 fs-4" style="font-weight:700;color:#8b5cf6;">{{ $suppliers->count() }}</div>
            <div class="text-muted" style="font-size:.78rem;">Supplier Terlibat</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Data Barang Masuk</span>
        <span class="badge bg-secondary">{{ $barangMasuks->total() }} transaksi</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>No. Faktur</th>
                    <th class="text-center">Jml Item</th>
                    <th class="text-center">Total Qty</th>
                    <th class="text-end">Total Nilai</th>
                    <th>Petugas</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangMasuks as $i => $bm)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $barangMasuks->firstItem() + $i }}</td>
                    <td>
                        <a href="{{ route('barang-masuk.show', $bm->id) }}"
                           class="text-primary text-decoration-none fw-500" style="font-weight:500;font-size:.83rem;">
                            {{ $bm->no_transaksi }}
                        </a>
                    </td>
                    <td style="font-size:.83rem;">{{ $bm->tanggal_masuk->format('d/m/Y') }}</td>
                    <td style="font-size:.83rem;">{{ $bm->supplier->nama_supplier }}</td>
                    <td class="text-muted" style="font-size:.8rem;">{{ $bm->no_faktur ?: '-' }}</td>
                    <td class="text-center" style="font-size:.83rem;">{{ $bm->details->count() }}</td>
                    <td class="text-center" style="font-size:.83rem;">{{ $bm->details->sum('jumlah') }}</td>
                    <td class="text-end fw-500" style="font-weight:500;font-size:.83rem;">
                        Rp {{ number_format($bm->total_harga, 0, ',', '.') }}
                    </td>
                    <td style="font-size:.8rem;">{{ $bm->user->name }}</td>
                    <td class="text-center">
                        @php $c = ['diterima'=>'success','pending'=>'warning','ditolak'=>'danger'][$bm->status]??'secondary'; @endphp
                        <span class="badge bg-{{ $c }}-subtle text-{{ $c }}" style="font-size:.7rem;">
                            {{ ucfirst($bm->status) }}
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
            @if($barangMasuks->count())
            <tfoot>
                <tr class="table-light fw-600" style="font-weight:600;">
                    <td colspan="7" class="text-end">Total</td>
                    <td class="text-end text-primary">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
    @if($barangMasuks->hasPages())
    <div class="card-footer bg-white py-2">{{ $barangMasuks->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection