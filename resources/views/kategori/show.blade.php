@extends('layouts.app')
@section('title', 'Detail Kategori')
@section('page-title', 'Detail Kategori')

@section('content')
<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header">Info Kategori</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;width:40%;">Kode</td>
                        <td><code>{{ $kategori->kode_kategori }}</code></td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">Nama</td>
                        <td class="fw-500" style="font-weight:500;">{{ $kategori->nama_kategori }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">Deskripsi</td>
                        <td style="font-size:.83rem;">{{ $kategori->deskripsi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">Status</td>
                        <td>
                            @if($kategori->is_active)
                                <span class="badge" style="background:#d1fae5;color:#065f46;">Aktif</span>
                            @else
                                <span class="badge" style="background:#fee2e2;color:#991b1b;">Nonaktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">Total Barang</td>
                        <td><span class="badge bg-primary">{{ $kategori->barangs_count }}</span></td>
                    </tr>
                </table>
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('kategori.edit', $kategori->id) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <a href="{{ route('kategori.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header">Barang dalam Kategori Ini</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Satuan</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangs as $brg)
                        <tr>
                            <td><code style="font-size:.75rem;">{{ $brg->kode_barang }}</code></td>
                            <td>
                                <a href="{{ route('barang.show', $brg->id) }}"
                                   class="text-decoration-none fw-500" style="font-weight:500;font-size:.83rem;">
                                    {{ $brg->nama_barang }}
                                </a>
                            </td>
                            <td class="text-muted" style="font-size:.83rem;">{{ $brg->satuan }}</td>
                            <td class="text-center" style="font-size:.83rem;">{{ $brg->stok }}</td>
                            <td class="text-center">
                                <span class="badge badge-stok-{{ $brg->status_stok }}" style="font-size:.68rem;">
                                    {{ ucfirst($brg->status_stok) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada barang</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($barangs->hasPages())
            <div class="card-footer bg-white py-2">{{ $barangs->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>
    </div>
</div>
@endsection