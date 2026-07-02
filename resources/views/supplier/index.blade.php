@extends('layouts.app')
@section('title', 'Supplier')
@section('page-title', 'Data Supplier')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Supplier</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('supplier.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Supplier
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('supplier.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama, kode, kota..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if(request()->anyFilled(['search','status']))
                <a href="{{ route('supplier.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-truck me-2 text-primary"></i>Daftar Supplier</span>
        <span class="badge bg-secondary">{{ $suppliers->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="40">#</th>
                    <th>Kode</th>
                    <th>Nama Supplier</th>
                    <th>Kontak</th>
                    <th>Kota</th>
                    <th class="text-center">Barang</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $i => $supplier)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $suppliers->firstItem() + $i }}</td>
                    <td><code style="font-size:.75rem;">{{ $supplier->kode_supplier }}</code></td>
                    <td>
                        <div class="fw-500" style="font-weight:500;">{{ $supplier->nama_supplier }}</div>
                        @if($supplier->kontak_person)
                        <div class="text-muted" style="font-size:.72rem;">{{ $supplier->kontak_person }}</div>
                        @endif
                    </td>
                    <td style="font-size:.83rem;">
                        <div>{{ $supplier->phone }}</div>
                        @if($supplier->email)
                        <div class="text-muted" style="font-size:.75rem;">{{ $supplier->email }}</div>
                        @endif
                    </td>
                    <td class="text-muted" style="font-size:.83rem;">{{ $supplier->kota ?: '-' }}</td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark border">{{ $supplier->barangs_count }}</span>
                    </td>
                    <td class="text-center">
                        @if($supplier->is_active)
                            <span class="badge" style="background:#d1fae5;color:#065f46;font-size:.72rem;">Aktif</span>
                        @else
                            <span class="badge" style="background:#fee2e2;color:#991b1b;font-size:.72rem;">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('supplier.show', $supplier->id) }}"
                               class="btn btn-sm btn-outline-info py-0 px-2" title="Detail">
                                <i class="bi bi-eye" style="font-size:.8rem;"></i>
                            </a>
                            <a href="{{ route('supplier.edit', $supplier->id) }}"
                               class="btn btn-sm btn-outline-primary py-0 px-2" title="Edit">
                                <i class="bi bi-pencil" style="font-size:.8rem;"></i>
                            </a>
                            <form action="{{ route('supplier.destroy', $supplier->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus supplier ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger py-0 px-2" title="Hapus">
                                    <i class="bi bi-trash" style="font-size:.8rem;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data supplier
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($suppliers->hasPages())
    <div class="card-footer bg-white py-2">{{ $suppliers->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection