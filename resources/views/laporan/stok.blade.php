@extends('layouts.app')
@section('title', 'Laporan Stok')
@section('page-title', 'Laporan Stok Barang')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Laporan Stok</li>
@endsection

@section('content')
{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('laporan.stok') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari kode, nama barang..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto">
                <select name="kategori_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <select name="status_stok" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="aman"   {{ request('status_stok') === 'aman'   ? 'selected' : '' }}>Aman</option>
                    <option value="rendah" {{ request('status_stok') === 'rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="habis"  {{ request('status_stok') === 'habis'  ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
            <div class="col-auto d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if(request()->anyFilled(['search','kategori_id','status_stok']))
                <a href="{{ route('laporan.stok') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </div>
            <div class="col-auto ms-auto d-flex gap-1">
                <a href="{{ route('laporan.export-stok-excel') }}{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}"
                   class="btn btn-sm btn-success">
                    <i class="bi bi-file-earmark-excel me-1"></i>Excel
                </a>
                <a href="{{ route('laporan.export-stok-pdf') }}{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}"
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
            <div class="fw-700 fs-4" style="font-weight:700;color:#3b82f6;">{{ $totalBarang }}</div>
            <div class="text-muted" style="font-size:.78rem;">Total Barang</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div class="fw-700 fs-4" style="font-weight:700;color:#10b981;">{{ $stokAman }}</div>
            <div class="text-muted" style="font-size:.78rem;">Stok Aman</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div class="fw-700 fs-4" style="font-weight:700;color:#f59e0b;">{{ $stokRendah }}</div>
            <div class="text-muted" style="font-size:.78rem;">Stok Rendah</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div class="fw-700 fs-4" style="font-weight:700;color:#ef4444;">{{ $stokHabis }}</div>
            <div class="text-muted" style="font-size:.78rem;">Stok Habis</div>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clipboard-data me-2 text-primary"></i>Data Stok Barang</span>
        <span class="badge bg-secondary">{{ $barangs->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Min</th>
                    <th class="text-end">Harga Beli</th>
                    <th class="text-end">Nilai Stok</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $i => $brg)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $barangs->firstItem() + $i }}</td>
                    <td><code style="font-size:.75rem;">{{ $brg->kode_barang }}</code></td>
                    <td>
                        <a href="{{ route('barang.show', $brg->id) }}"
                           class="text-decoration-none fw-500" style="font-weight:500;font-size:.83rem;">
                            {{ $brg->nama_barang }}
                        </a>
                        @if($brg->lokasi_rak)
                        <div class="text-muted" style="font-size:.7rem;"><i class="bi bi-geo-alt me-1"></i>{{ $brg->lokasi_rak }}</div>
                        @endif
                    </td>
                    <td><span class="badge bg-light text-dark border" style="font-size:.7rem;">{{ $brg->kategori->nama_kategori }}</span></td>
                    <td class="text-muted" style="font-size:.83rem;">{{ strtoupper($brg->satuan) }}</td>
                    <td class="text-center">
                        <span class="fw-600 {{ $brg->stok == 0 ? 'text-danger' : ($brg->status_stok === 'rendah' ? 'text-warning' : 'text-success') }}"
                              style="font-weight:600;">
                            {{ number_format($brg->stok) }}
                        </span>
                    </td>
                    <td class="text-center text-muted" style="font-size:.83rem;">{{ $brg->stok_minimum }}</td>
                    <td class="text-end" style="font-size:.83rem;">Rp {{ number_format($brg->harga_beli, 0, ',', '.') }}</td>
                    <td class="text-end" style="font-size:.83rem;">
                        <span class="fw-500" style="font-weight:500;">
                            Rp {{ number_format($brg->stok * $brg->harga_beli, 0, ',', '.') }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge badge-stok-{{ $brg->status_stok }}" style="font-size:.68rem;">
                            {{ ucfirst($brg->status_stok) }}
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
            @if($barangs->count())
            <tfoot>
                <tr class="table-light fw-600" style="font-weight:600;">
                    <td colspan="8" class="text-end">Total Nilai Stok</td>
                    <td class="text-end text-primary">
                        Rp {{ number_format($barangs->sum(fn($b) => $b->stok * $b->harga_beli), 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
    @if($barangs->hasPages())
    <div class="card-footer bg-white py-2">{{ $barangs->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection