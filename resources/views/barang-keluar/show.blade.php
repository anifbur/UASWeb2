@extends('layouts.app')
@section('title', 'Detail Barang Keluar')
@section('page-title', 'Detail Barang Keluar')

@section('content')
<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header">Info Transaksi</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;width:45%;">No. Transaksi</td>
                        <td><code class="fw-600">{{ $barangKeluar->no_transaksi }}</code></td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">Tanggal</td>
                        <td style="font-size:.83rem;">{{ $barangKeluar->tanggal_keluar->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">Penerima</td>
                        <td style="font-size:.83rem;">{{ $barangKeluar->penerima ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">Departemen</td>
                        <td style="font-size:.83rem;">{{ $barangKeluar->departemen ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">Keperluan</td>
                        <td style="font-size:.83rem;">{{ $barangKeluar->keperluan ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">Input oleh</td>
                        <td style="font-size:.83rem;">{{ $barangKeluar->user->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">Status</td>
                        <td>
                            @php $c = ['disetujui'=>'success','pending'=>'warning','ditolak'=>'danger'][$barangKeluar->status]??'secondary'; @endphp
                            <span class="badge bg-{{ $c }}-subtle text-{{ $c }}">{{ ucfirst($barangKeluar->status) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">Keterangan</td>
                        <td style="font-size:.83rem;">{{ $barangKeluar->keterangan ?: '-' }}</td>
                    </tr>
                </table>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted" style="font-size:.83rem;">Total Nilai</span>
                    <span class="fw-700 text-primary" style="font-weight:700;">
                        Rp {{ number_format($barangKeluar->total_harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('laporan.cetak-keluar', $barangKeluar->id) }}" target="_blank"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-printer me-1"></i>Cetak
                </a>
                <a href="{{ route('barang-keluar.index') }}" class="btn btn-sm btn-outline-secondary ms-auto">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-list-ul me-2 text-primary"></i>Detail Barang Keluar</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barangKeluar->details as $i => $d)
                        <tr>
                            <td class="text-muted" style="font-size:.8rem;">{{ $i + 1 }}</td>
                            <td>
                                <div class="fw-500" style="font-weight:500;font-size:.83rem;">
                                    {{ $d->barang->nama_barang }}
                                </div>
                                <code style="font-size:.72rem;">{{ $d->barang->kode_barang }}</code>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border" style="font-size:.7rem;">
                                    {{ $d->barang->kategori->nama_kategori }}
                                </span>
                            </td>
                            <td class="text-center" style="font-size:.83rem;">
                                {{ $d->jumlah }} {{ $d->barang->satuan }}
                            </td>
                            <td class="text-end" style="font-size:.83rem;">
                                Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="text-end fw-500" style="font-weight:500;font-size:.83rem;">
                                Rp {{ number_format($d->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="5" class="text-end fw-600" style="font-weight:600;">Total</td>
                            <td class="text-end fw-700 text-primary" style="font-weight:700;">
                                Rp {{ number_format($barangKeluar->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection