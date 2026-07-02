@extends('layouts.app')
@section('title', 'Kategori Barang')
@section('page-title', 'Kategori Barang')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Kategori</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </a>
</div>

{{-- Search --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('kategori.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari kategori..."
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
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if(request()->anyFilled(['search','status']))
                <a href="{{ route('kategori.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-tag me-2 text-primary"></i>Daftar Kategori</span>
        <span class="badge bg-secondary">{{ $kategoris->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="45">#</th>
                    <th>Kode</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah Barang</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $i => $kategori)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $kategoris->firstItem() + $i }}</td>
                    <td><code style="font-size:.78rem;">{{ $kategori->kode_kategori }}</code></td>
                    <td>
                        <div class="fw-500" style="font-weight:500;">{{ $kategori->nama_kategori }}</div>
                    </td>
                    <td class="text-muted" style="font-size:.83rem;">{{ Str::limit($kategori->deskripsi, 50) ?: '-' }}</td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark border">{{ $kategori->barangs_count }}</span>
                    </td>
                    <td class="text-center">
                        @if($kategori->is_active)
                            <span class="badge" style="background:#d1fae5;color:#065f46;font-size:.72rem;">Aktif</span>
                        @else
                            <span class="badge" style="background:#fee2e2;color:#991b1b;font-size:.72rem;">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('kategori.show', $kategori->id) }}"
                               class="btn btn-sm btn-outline-info py-0 px-2" title="Detail">
                                <i class="bi bi-eye" style="font-size:.8rem;"></i>
                            </a>
                            <a href="{{ route('kategori.edit', $kategori->id) }}"
                               class="btn btn-sm btn-outline-primary py-0 px-2" title="Edit">
                                <i class="bi bi-pencil" style="font-size:.8rem;"></i>
                            </a>
                            <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus kategori {{ $kategori->nama_kategori }}?')">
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
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Tidak ada data kategori
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kategoris->hasPages())
    <div class="card-footer bg-white py-2">
        {{ $kategoris->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection