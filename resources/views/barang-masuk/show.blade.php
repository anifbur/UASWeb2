@extends('layouts.app')
@section('title', 'Detail Barang Masuk')
@section('page-title', 'Detail Barang Masuk')

@section('content')
<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header">Info Transaksi</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted" style="font-size:.8rem;width:45%;">No. Transaksi</td>
                        <td><code class="fw-600">{{ $barangMasuk->no_transaksi }}</code></td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Tanggal</td>
                        <td style="font-size:.83rem;">{{ $barangMasuk->tanggal_masuk->format('d F Y') }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Supplier</td>
                        <td style="font-size:.83rem;">{{ $barangMasuk->supplier->nama_supplier }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">No. Faktur</td>
                        <td style="font-size:.83rem;">{{ $barangMasuk->no_faktur ?: '-' }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Input oleh</td>
                        <td style="font-size:.83rem;">{{ $barangMasuk->user->name }}</td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Status</td>
                        <td>
                            @php $c = ['diterima'=>'success','pending'=>'warning','ditolak'=>'danger'][$barangMasuk->status]??'secondary'; @endphp
                            <span class="badge bg-{{ $c }}-subtle text-{{ $c }}">{{ ucfirst($barangMasuk->status) }}</span>
                        </td></tr>
                    <tr><td class="text-muted" style="font-size:.8rem;">Keterangan</td>
                        <td style="font-size:.83rem;">{{ $barangMasuk->keterangan ?: '-' }}</td></tr>
                </table>

                <hr>

                {{-- QR Code menuju laporan PDF --}}
                <div class="text-center mb-3">
                    <div id="qrCanvas" class="d-inline-block"></div>
                    <div class="text-muted mt-2" style="font-size:.72rem;">
                        <i class="bi bi-qr-code me-1"></i>Scan untuk buka laporan PDF
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted" style="font-size:.83rem;">Total Harga</span>
                    <span class="fw-700 text-primary" style="font-weight:700;">
                        Rp {{ number_format($barangMasuk->total_harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('laporan.cetak-masuk', $barangMasuk->id) }}" target="_blank"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-printer me-1"></i>Cetak
                </a>
                <a href="{{ route('barang-masuk.index') }}" class="btn btn-sm btn-outline-secondary ms-auto">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-list-ul me-2 text-primary"></i>Detail Barang</div>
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
                        @foreach($barangMasuk->details as $i => $d)
                        <tr>
                            <td class="text-muted" style="font-size:.8rem;">{{ $i + 1 }}</td>
                            <td>
                                <div class="fw-500" style="font-weight:500;font-size:.83rem;">{{ $d->barang->nama_barang }}</div>
                                <code style="font-size:.72rem;">{{ $d->barang->kode_barang }}</code>
                            </td>
                            <td><span class="badge bg-light text-dark border" style="font-size:.7rem;">{{ $d->barang->kategori->nama_kategori }}</span></td>
                            <td class="text-center" style="font-size:.83rem;">{{ $d->jumlah }} {{ $d->barang->satuan }}</td>
                            <td class="text-end" style="font-size:.83rem;">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                            <td class="text-end fw-500" style="font-weight:500;font-size:.83rem;">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="5" class="text-end fw-600" style="font-weight:600;">Total</td>
                            <td class="text-end fw-700 text-primary" style="font-weight:700;">
                                Rp {{ number_format($barangMasuk->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    new QRCode(document.getElementById('qrCanvas'), {
        text: "{{ route('laporan.cetak-masuk', $barangMasuk->id) }}",
        width: 130,
        height: 130,
        colorDark: "#1e2a3a",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.M
    });
</script>
@endpush
@endsection