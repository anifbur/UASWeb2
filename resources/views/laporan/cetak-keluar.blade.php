<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Barang Keluar - {{ $barangKeluar->no_transaksi }}</title>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <style>
        * { margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif;font-size:11px; }
        body { padding:24px; }
        .print-btn {
            position:fixed;top:10px;right:10px;padding:6px 14px;
            background:#3b82f6;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:12px;
        }
        h2 { font-size:15px;text-align:center;margin-bottom:4px; }
        p.sub { text-align:center;color:#64748b;margin-bottom:16px;font-size:10px; }

        .header-wrap {
            display:flex;justify-content:space-between;
            align-items:flex-start;margin-bottom:16px;
        }
        .info-grid { width:60%; }
        .info-grid table { width:100%; }
        .info-grid td { padding:3px 6px;font-size:11px; }
        .info-grid .label { color:#64748b;width:110px; }
        .info-grid .value { font-weight:600; }

        .qr-box { text-align:center; }
        .qr-box p { font-size:9px;color:#64748b;margin-top:3px; }

        table.detail { width:100%;border-collapse:collapse;margin-top:8px; }
        table.detail th {
            background:#1e2a3a;color:#fff;
            padding:6px 8px;text-align:left;
        }
        table.detail td { padding:5px 8px;border-bottom:1px solid #e2e8f0; }
        table.detail tr:nth-child(even) td { background:#f8fafc; }
        .text-end { text-align:right; }
        .text-center { text-align:center; }
        .total-row td { font-weight:700;background:#eff6ff !important;color:#1e40af; }

        .footer {
            display:flex;justify-content:flex-end;
            margin-top:24px;font-size:11px;text-align:center;
        }
        .ttd { width:160px; }
        .ttd .line { border-top:1px solid #1e293b;margin-top:50px;padding-top:4px; }

        @media print { .print-btn { display:none; } }
    </style>
</head>
<body>

<button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>

<h2>BUKTI BARANG KELUAR</h2>
<p class="sub">Klosset — Sistem Inventaris Barang</p>

<div class="header-wrap">
    <div class="info-grid">
        <table>
            <tr>
                <td class="label">No. Transaksi</td>
                <td>:</td>
                <td class="value">{{ $barangKeluar->no_transaksi }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal</td>
                <td>:</td>
                <td class="value">{{ $barangKeluar->tanggal_keluar->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="label">Penerima</td>
                <td>:</td>
                <td class="value">{{ $barangKeluar->penerima ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Departemen</td>
                <td>:</td>
                <td>{{ $barangKeluar->departemen ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Keperluan</td>
                <td>:</td>
                <td>{{ $barangKeluar->keperluan ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td>:</td>
                <td class="value">{{ ucfirst($barangKeluar->status) }}</td>
            </tr>
            <tr>
                <td class="label">Diinput Oleh</td>
                <td>:</td>
                <td>{{ $barangKeluar->user->name }}</td>
            </tr>
            @if($barangKeluar->keterangan)
            <tr>
                <td class="label">Keterangan</td>
                <td>:</td>
                <td>{{ $barangKeluar->keterangan }}</td>
            </tr>
            @endif
        </table>
    </div>
    <div class="qr-box">
        <canvas id="qrCanvas"></canvas>
        <p>Scan untuk verifikasi</p>
    </div>
</div>

<table class="detail">
    <thead>
        <tr>
            <th style="width:28px;">#</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th class="text-center">Jumlah</th>
            <th class="text-center">Satuan</th>
            <th class="text-end">Harga Satuan</th>
            <th class="text-end">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($barangKeluar->details as $i => $d)
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>{{ $d->barang->kode_barang }}</td>
            <td>{{ $d->barang->nama_barang }}</td>
            <td>{{ $d->barang->kategori->nama_kategori }}</td>
            <td class="text-center">{{ $d->jumlah }}</td>
            <td class="text-center">{{ $d->barang->satuan }}</td>
            <td class="text-end">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
            <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr class="total-row">
            <td colspan="7" class="text-end">TOTAL</td>
            <td class="text-end">Rp {{ number_format($barangKeluar->total_harga, 0, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>

<div class="footer">
    <div class="ttd">
        <div>{{ now()->format('d F Y') }}</div>
        <div style="color:#64748b;font-size:10px;">Petugas Gudang</div>
        <div class="line">{{ $barangKeluar->user->name }}</div>
    </div>
</div>

<script>
    QRCode.toCanvas(document.getElementById('qrCanvas'), 
        "No Transaksi : {{ $barangKeluar->no_transaksi }}\n" +
        "Tanggal      : {{ $barangKeluar->tanggal_keluar->format('d/m/Y') }}\n" +
        "Penerima     : {{ $barangKeluar->penerima ?? '-' }}\n" +
        "Total        : Rp {{ number_format($barangKeluar->total_harga, 0, ',', '.') }}\n" +
        "Status       : {{ ucfirst($barangKeluar->status) }}", 
    {
        width: 100, margin: 1,
        color: { dark: '#1e2a3a', light: '#ffffff' }
    });
</script>
</body>
</html>