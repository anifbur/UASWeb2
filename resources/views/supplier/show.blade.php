@extends('layouts.app')
@section('title', 'Detail Supplier')
@section('page-title', 'Detail Supplier')

@section('content')
<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Info Supplier</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted" style="font-size:.8rem;width:45%;">Kode</td><td><code>{{ $supplier->kode_supplier }}</code></td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Nama</td><td class="fw-500" style="font-weight:500;">{{ $supplier->nama_supplier }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Kontak</td><td style="font-size:.83rem;">{{ $supplier->kontak_person ?: '-' }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Phone</td><td style="font-size:.83rem;">{{ $supplier->phone }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Email</td><td style="font-size:.83rem;">{{ $supplier->email ?: '-' }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Kota</td><td style="font-size:.83rem;">{{ $supplier->kota ?: '-' }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Alamat</td><td style="font-size:.83rem;">{{ $supplier->alamat ?: '-' }}</td></tr>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">Status</td>
                        <td>
                            @if($supplier->is_active)
                                <span class="badge" style="background:#d1fae5;color:#065f46;">Aktif</span>
                            @else
                                <span class="badge" style="background:#fee2e2;color:#991b1b;">Nonaktif</span>
                            @endif
                        </td>
                    </tr>
                </table>
                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('supplier.edit', $supplier->id) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <a href="{{ route('supplier.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-8">
        <div class="card mb-3">
            <div class="card-header">Barang dari Supplier Ini</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Barang</th><th>Harga Supplier</th><th class="text-center">Preferred</th></tr></thead>
                    <tbody>
                        @forelse($supplier->barangs as $brg)
                        <tr>
                            <td>
                                <div class="fw-500" style="font-weight:500;font-size:.83rem;">{{ $brg->nama_barang }}</div>
                                <code style="font-size:.72rem;">{{ $brg->kode_barang }}</code>
                            </td>
                            <td style="font-size:.83rem;">Rp {{ number_format($brg->pivot->harga_supplier, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if($brg->pivot->is_preferred)
                                    <i class="bi bi-star-fill text-warning"></i>
                                @else
                                    <i class="bi bi-star text-muted"></i>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-3 text-muted">Belum ada barang</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Riwayat Barang Masuk</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>No. Transaksi</th><th>Tanggal</th><th class="text-end">Total</th><th class="text-center">Status</th></tr></thead>
                    <tbody>
                        @forelse($supplier->barangMasuks as $bm)
                        <tr>
                            <td>
                                <a href="{{ route('barang-masuk.show', $bm->id) }}"
                                   class="text-primary text-decoration-none" style="font-size:.83rem;">
                                    {{ $bm->no_transaksi }}
                                </a>
                            </td>
                            <td class="text-muted" style="font-size:.8rem;">{{ $bm->tanggal_masuk->format('d/m/Y') }}</td>
                            <td class="text-end" style="font-size:.83rem;">Rp {{ number_format($bm->total_harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge bg-success-subtle text-success" style="font-size:.7rem;">{{ ucfirst($bm->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada transaksi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection