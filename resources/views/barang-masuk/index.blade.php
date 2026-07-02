@extends('layouts.app')
@section('title', 'Barang Masuk')
@section('page-title', 'Barang Masuk')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Barang Masuk</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('barang-masuk.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Input Barang Masuk
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('barang-masuk.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="No. transaksi, supplier..."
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
                <input type="date" name="tanggal_dari" class="form-control form-control-sm"
                       value="{{ request('tanggal_dari') }}" placeholder="Dari">
            </div>
            <div class="col-auto">
                <input type="date" name="tanggal_sampai" class="form-control form-control-sm"
                       value="{{ request('tanggal_sampai') }}" placeholder="Sampai">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if(request()->anyFilled(['search','supplier_id','tanggal_dari','tanggal_sampai']))
                <a href="{{ route('barang-masuk.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Daftar Barang Masuk</span>
        <span class="badge bg-secondary">{{ $barangMasuks->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Transaksi</th>
                    <th>Supplier</th>
                    <th>Tanggal</th>
                    <th>No. Faktur</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Total</th>
                    <th>Input oleh</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangMasuks as $i => $bm)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $barangMasuks->firstItem() + $i }}</td>
                    <td>
                        <a href="{{ route('barang-masuk.show', $bm->id) }}"
                           class="text-primary fw-500 text-decoration-none" style="font-weight:500;font-size:.83rem;">
                            {{ $bm->no_transaksi }}
                        </a>
                    </td>
                    <td style="font-size:.83rem;">{{ $bm->supplier->nama_supplier }}</td>
                    <td style="font-size:.83rem;">{{ $bm->tanggal_masuk->format('d/m/Y') }}</td>
                    <td class="text-muted" style="font-size:.8rem;">{{ $bm->no_faktur ?: '-' }}</td>
                    <td class="text-center">
                        @php $statusColor = ['diterima'=>'success','pending'=>'warning','ditolak'=>'danger'][$bm->status] ?? 'secondary'; @endphp
                        <span class="badge bg-{{ $statusColor }}-subtle text-{{ $statusColor }}" style="font-size:.7rem;">
                            {{ ucfirst($bm->status) }}
                        </span>
                    </td>
                    <td class="text-end" style="font-size:.83rem;">Rp {{ number_format($bm->total_harga, 0, ',', '.') }}</td>
                    <td class="text-muted" style="font-size:.8rem;">{{ $bm->user->name }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('barang-masuk.show', $bm->id) }}"
                               class="btn btn-sm btn-outline-info py-0 px-2">
                                <i class="bi bi-eye" style="font-size:.8rem;"></i>
                            </a>
                            @if($bm->status === 'pending')
                            <a href="{{ route('barang-masuk.edit', $bm->id) }}"
                               class="btn btn-sm btn-outline-primary py-0 px-2">
                                <i class="bi bi-pencil" style="font-size:.8rem;"></i>
                            </a>
                            @endif
                            @if(auth()->user()->isAdmin())
                            <form action="{{ route('barang-masuk.destroy', $bm->id) }}" method="POST"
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
    @if($barangMasuks->hasPages())
    <div class="card-footer bg-white py-2">{{ $barangMasuks->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection