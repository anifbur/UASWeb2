@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- ===== STAT CARDS ===== --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-blue">
            <i class="bi bi-box-seam stat-icon"></i>
            <div class="stat-value">{{ number_format($totalBarang) }}</div>
            <div class="stat-label">Total Barang</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-green">
            <i class="bi bi-box-arrow-in-down stat-icon"></i>
            <div class="stat-value">{{ number_format($totalBarangMasukBulanIni) }}</div>
            <div class="stat-label">Masuk Bulan Ini</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-orange">
            <i class="bi bi-box-arrow-up stat-icon"></i>
            <div class="stat-value">{{ number_format($totalBarangKeluarBulanIni) }}</div>
            <div class="stat-label">Keluar Bulan Ini</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-red">
            <i class="bi bi-exclamation-triangle stat-icon"></i>
            <div class="stat-value">{{ number_format($barangStokRendah) }}</div>
            <div class="stat-label">Stok Rendah</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-purple">
            <i class="bi bi-tag stat-icon"></i>
            <div class="stat-value">{{ number_format($totalKategori) }}</div>
            <div class="stat-label">Kategori</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-teal">
            <i class="bi bi-truck stat-icon"></i>
            <div class="stat-value">{{ number_format($totalSupplier) }}</div>
            <div class="stat-label">Supplier</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#64748b,#475569);">
            <i class="bi bi-people stat-icon"></i>
            <div class="stat-value">{{ number_format($totalPengguna) }}</div>
            <div class="stat-label">Pengguna</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#0ea5e9,#0284c7);">
            <i class="bi bi-currency-dollar stat-icon"></i>
            <div class="stat-value" style="font-size:1.2rem;">Rp {{ number_format($nilaiStokTotal, 0, ',', '.') }}</div>
            <div class="stat-label">Nilai Stok Total</div>
        </div>
    </div>
</div>

{{-- ===== CHARTS ===== --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-bar-chart me-2 text-primary"></i>Barang Masuk vs Keluar (12 Bulan Terakhir)</span>
            </div>
            <div class="card-body">
                <canvas id="chartMasukKeluar" height="110"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-pie-chart me-2 text-primary"></i>Stok per Kategori
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="chartKategori" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ===== TABLES ===== --}}
<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Barang Stok Rendah</span>
                <a href="{{ route('laporan.stok') }}" class="btn btn-sm btn-outline-secondary" style="font-size:.75rem;">
                    Lihat Semua
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Min</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangStokRendahList as $brg)
                        <tr>
                            <td>
                                <div class="fw-500" style="font-weight:500;font-size:.83rem;">{{ $brg->nama_barang }}</div>
                                <div class="text-muted" style="font-size:.72rem;">{{ $brg->kode_barang }}</div>
                            </td>
                            <td class="text-center">
                                <span class="fw-600 {{ $brg->stok == 0 ? 'text-danger' : 'text-warning' }}" style="font-weight:600;">
                                    {{ $brg->stok }}
                                </span>
                            </td>
                            <td class="text-center text-muted" style="font-size:.83rem;">{{ $brg->stok_minimum }}</td>
                            <td class="text-center">
                                @if($brg->stok == 0)
                                    <span class="badge badge-stok-habis" style="font-size:.68rem;">Habis</span>
                                @else
                                    <span class="badge badge-stok-rendah" style="font-size:.68rem;">Rendah</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4" style="font-size:.83rem;">
                                <i class="bi bi-check-circle text-success me-1"></i>Semua stok aman
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Transaksi Masuk Terbaru</span>
                <a href="{{ route('barang-masuk.index') }}" class="btn btn-sm btn-outline-secondary" style="font-size:.75rem;">
                    Lihat Semua
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Supplier</th>
                            <th>Tanggal</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $trx)
                        <tr>
                            <td>
                                <a href="{{ route('barang-masuk.show', $trx->id) }}"
                                   class="text-primary fw-500 text-decoration-none" style="font-size:.8rem;font-weight:500;">
                                    {{ $trx->no_transaksi }}
                                </a>
                            </td>
                            <td style="font-size:.83rem;">{{ $trx->supplier->nama_supplier }}</td>
                            <td class="text-muted" style="font-size:.78rem;">{{ $trx->tanggal_masuk->format('d/m/Y') }}</td>
                            <td class="text-end" style="font-size:.83rem;">
                                Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4" style="font-size:.83rem;">
                                Belum ada transaksi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Chart Barang Masuk vs Keluar
const ctxLine = document.getElementById('chartMasukKeluar').getContext('2d');
new Chart(ctxLine, {
    type: 'bar',
    data: {
        labels:@json($chartData['labels']),
        datasets: [
            {
                label: 'Barang Masuk',
                data: @json($chartData['dataMasuk']),
                backgroundColor: 'rgba(59,130,246,.7)',
                borderColor: '#3b82f6',
                borderWidth: 1,
                borderRadius: 4,
            },
            {
                label: 'Barang Keluar',
                data: @json($chartData['dataKeluar']),
                backgroundColor: 'rgba(245,158,11,.7)',
                borderColor: '#f59e0b',
                borderWidth: 1,
                borderRadius: 4,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});

// Chart Stok per Kategori
const ctxPie = document.getElementById('chartKategori').getContext('2d');
new Chart(ctxPie, {
    type: 'doughnut',
    data: {
        labels: @json($chartKategori['labels']),
        datasets: [{
            data: @json($chartKategori['values']),
            backgroundColor: [
                '#3b82f6','#10b981','#f59e0b','#ef4444',
                '#8b5cf6','#14b8a6','#f97316','#06b6d4'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 12 } }
        },
        cutout: '65%'
    }
});
</script>
@endpush