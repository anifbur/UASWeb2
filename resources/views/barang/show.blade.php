@extends('layouts.app')
@section('title', 'Detail Barang')
@section('page-title', 'Detail Barang')

@section('content')
<div class="row g-3">
    {{-- Info Barang --}}
    <div class="col-12 col-lg-4">
        <div class="card mb-3">
            <div class="card-body text-center p-4">
                @if($barang->foto)
                <img src="{{ $barang->foto_url }}" alt="{{ $barang->nama_barang }}"
                     style="width:120px;height:120px;object-fit:cover;border-radius:12px;border:2px solid #e2e8f0;" class="mb-3">
                @else
                <div style="width:120px;height:120px;background:#f1f5f9;border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                    <i class="bi bi-box-seam text-muted" style="font-size:2.5rem;"></i>
                </div>
                @endif
                <h6 class="fw-600 mb-1" style="font-weight:600;">{{ $barang->nama_barang }}</h6>
                <code class="text-muted" style="font-size:.75rem;">{{ $barang->kode_barang }}</code>

                <div class="mt-3">
                    <span class="badge badge-stok-{{ $barang->status_stok }} px-3 py-2" style="font-size:.8rem;">
                        {{ ucfirst($barang->status_stok) }} — {{ $barang->stok }} {{ $barang->satuan }}
                    </span>
                </div>
            </div>
            <div class="card-body pt-0">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted" style="font-size:.8rem;">Kategori</td>
                        <td><span class="badge bg-light text-dark border">{{ $barang->kategori->nama_kategori }}</span></td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Satuan</td>
                        <td style="font-size:.83rem;">{{ strtoupper($barang->satuan) }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Stok Min</td>
                        <td style="font-size:.83rem;">{{ $barang->stok_minimum }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Lokasi Rak</td>
                        <td style="font-size:.83rem;">{{ $barang->lokasi_rak ?: '-' }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Harga Beli</td>
                        <td style="font-size:.83rem;">Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Harga Jual</td>
                        <td style="font-size:.83rem;">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td></tr>
                </table>
                @if($barang->deskripsi)
                <p class="text-muted mt-2 mb-0" style="font-size:.8rem;">{{ $barang->deskripsi }}</p>
                @endif
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-sm btn-primary flex-grow-1">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
        </div>

        {{-- Suppliers --}}
        @if($barang->suppliers->count())
        <div class="card">
            <div class="card-header">Supplier</div>
            <div class="list-group list-group-flush">
                @foreach($barang->suppliers as $sup)
                <div class="list-group-item py-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fw-500" style="font-weight:500;font-size:.83rem;">{{ $sup->nama_supplier }}</div>
                            <div class="text-muted" style="font-size:.72rem;">Rp {{ number_format($sup->pivot->harga_supplier, 0, ',', '.') }}</div>
                        </div>
                        @if($sup->pivot->is_preferred)
                        <i class="bi bi-star-fill text-warning"></i>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Riwayat Transaksi --}}
    <div class="col-12 col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-arrow-down-circle me-2 text-success"></i>Riwayat Masuk</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>No. Transaksi</th><th>Tanggal</th><th>Supplier</th><th class="text-center">Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                        @forelse($barang->detailBarangMasuks->take(8) as $d)
                        <tr>
                            <td><a href="{{ route('barang-masuk.show', $d->barangMasuk->id) }}"
                                   class="text-primary text-decoration-none" style="font-size:.8rem;">
                                {{ $d->barangMasuk->no_transaksi }}</a></td>
                            <td class="text-muted" style="font-size:.8rem;">{{ $d->barangMasuk->tanggal_masuk->format('d/m/Y') }}</td>
                            <td style="font-size:.8rem;">{{ $d->barangMasuk->supplier->nama_supplier }}</td>
                            <td class="text-center" style="font-size:.83rem;">{{ $d->jumlah }} {{ $barang->satuan }}</td>
                            <td class="text-end" style="font-size:.83rem;">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-3 text-muted">Belum ada riwayat masuk</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-arrow-up-circle me-2 text-danger"></i>Riwayat Keluar</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>No. Transaksi</th><th>Tanggal</th><th>Penerima</th><th class="text-center">Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                        @forelse($barang->detailBarangKeluars->take(8) as $d)
                        <tr>
                            <td><a href="{{ route('barang-keluar.show', $d->barangKeluar->id) }}"
                                   class="text-primary text-decoration-none" style="font-size:.8rem;">
                                {{ $d->barangKeluar->no_transaksi }}</a></td>
                            <td class="text-muted" style="font-size:.8rem;">{{ $d->barangKeluar->tanggal_keluar->format('d/m/Y') }}</td>
                            <td style="font-size:.8rem;">{{ $d->barangKeluar->penerima ?: '-' }}</td>
                            <td class="text-center" style="font-size:.83rem;">{{ $d->jumlah }} {{ $barang->satuan }}</td>
                            <td class="text-end" style="font-size:.83rem;">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-3 text-muted">Belum ada riwayat keluar</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection