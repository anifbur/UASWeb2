@extends('layouts.app')
@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Barang</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Barang
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('barang.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari kode, nama..."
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
                <select name="stok_status" class="form-select form-select-sm">
                    <option value="">Semua Stok</option>
                    <option value="aman" {{ request('stok_status') === 'aman' ? 'selected' : '' }}>Stok Aman</option>
                    <option value="rendah" {{ request('stok_status') === 'rendah' ? 'selected' : '' }}>Stok Rendah</option>
                    <option value="habis" {{ request('stok_status') === 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if(request()->anyFilled(['search','kategori_id','stok_status','status']))
                <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-box-seam me-2 text-primary"></i>Daftar Barang</span>
        <span class="badge bg-secondary">{{ $barangs->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="40">#</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th class="text-center">Stok</th>
                    <th class="text-end">Harga Beli</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $i => $brg)
                <tr>
                    <td class="text-muted" style="font-size:.8rem;">{{ $barangs->firstItem() + $i }}</td>
                    <td><code style="font-size:.75rem;">{{ $brg->kode_barang }}</code></td>
                    <td>
                        <div class="fw-500" style="font-weight:500;font-size:.875rem;">{{ $brg->nama_barang }}</div>
                        @if($brg->lokasi_rak)
                        <div class="text-muted" style="font-size:.7rem;"><i class="bi bi-geo-alt me-1"></i>{{ $brg->lokasi_rak }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border" style="font-size:.72rem;">
                            {{ $brg->kategori->nama_kategori }}
                        </span>
                    </td>
                    <td class="text-muted" style="font-size:.83rem;">{{ $brg->satuan }}</td>
                    <td class="text-center">
                        <span class="fw-600 {{ $brg->stok == 0 ? 'text-danger' : ($brg->status_stok === 'rendah' ? 'text-warning' : 'text-success') }}"
                              style="font-weight:600;">
                            {{ number_format($brg->stok) }}
                        </span>
                    </td>
                    <td class="text-end" style="font-size:.83rem;">
                        Rp {{ number_format($brg->harga_beli, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        <span class="badge badge-stok-{{ $brg->status_stok }}" style="font-size:.68rem;">
                            {{ ucfirst($brg->status_stok) }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('barang.show', $brg->id) }}"
                               class="btn btn-sm btn-outline-info py-0 px-2" title="Detail">
                                <i class="bi bi-eye" style="font-size:.8rem;"></i>
                            </a>
                            <a href="{{ route('barang.edit', $brg->id) }}"
                               class="btn btn-sm btn-outline-primary py-0 px-2" title="Edit">
                                <i class="bi bi-pencil" style="font-size:.8rem;"></i>
                            </a>
                            <form action="{{ route('barang.destroy', $brg->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus barang {{ $brg->nama_barang }}?')">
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
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data barang
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($barangs->hasPages())
    <div class="card-footer bg-white py-2">{{ $barangs->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection