<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Keluar</title>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <style>
        * { margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif;font-size:11px; }
        body { padding:20px; }
        h2 { font-size:15px;text-align:center;margin-bottom:4px; }
        p.sub { text-align:center;color:#64748b;margin-bottom:12px;font-size:10px; }
        table { width:100%;border-collapse:collapse; }
        th { background:#1e2a3a;color:#fff;padding:6px 8px;text-align:left; }
        td { padding:5px 8px;border-bottom:1px solid #e2e8f0; }
        tr:nth-child(even) td { background:#f8fafc; }
        .text-end { text-align:right; }

        .print-btn {
            position:fixed;top:10px;right:10px;padding:6px 14px;
            background:#3b82f6;color:#fff;border:none;border-radius:6px;cursor:pointer;
        }

        .qr-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 14px;
        }

        .qr-info { font-size:10px; color:#475569; line-height:1.7; }
        .qr-info span { font-weight:700; color:#1e2a3a; }

        .qr-box { text-align:center; }
        .qr-box p { font-size:9px; color:#64748b; margin-top:3px; }

        @media print { .print-btn { display:none; } }
    </style>
</head>
<body>

<button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>

<h2>LAPORAN BARANG KELUAR</h2>
<p class="sub">
    Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d
    {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }} —
    Dicetak {{ now()->format('d F Y H:i') }}
</p>

{{-- QR + Info ringkasan --}}
<div class="qr-wrapper">
    <div class="qr-info">
        <div>Periode &nbsp;&nbsp;: <span>{{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</span></div>
        <div>Transaksi : <span>{{ count($barangKeluars) }} transaksi</span></div>
        <div>Total Nilai : <span>Rp {{ number_format($totalNilai, 0, ',', '.') }}</span></div>
        <div>Dicetak &nbsp;&nbsp;: <span>{{ now()->format('d/m/Y H:i') }}</span></div>
    </div>
    <div class="qr-box">
        <canvas id="qrCanvas"></canvas>
        <p>Scan untuk verifikasi</p>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>No Transaksi</th>
            <th>Tanggal</th>
            <th>Penerima</th>
            <th>Departemen</th>
            <th>Keperluan</th>
            <th class="text-end">Total Nilai</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($barangKeluars as $i => $bk)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $bk->no_transaksi }}</td>
            <td>{{ $bk->tanggal_keluar->format('d/m/Y') }}</td>
            <td>{{ $bk->penerima ?? '-' }}</td>
            <td>{{ $bk->departemen ?? '-' }}</td>
            <td>{{ $bk->keperluan ?? '-' }}</td>
            <td class="text-end">Rp {{ number_format($bk->total_harga, 0, ',', '.') }}</td>
            <td>{{ ucfirst($bk->status) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="6" class="text-end" style="font-weight:700;">Total</td>
            <td class="text-end" style="font-weight:700;">
                Rp {{ number_format($totalNilai, 0, ',', '.') }}
            </td>
            <td></td>
        </tr>
    </tfoot>
</table>

<script>
    const qrData = "LAPORAN BARANG KELUAR\n"
                 + "Periode : {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}\n"
                 + "Transaksi : {{ count($barangKeluars) }}\n"
                 + "Total Nilai : Rp {{ number_format($totalNilai, 0, ',', '.') }}\n"
                 + "Dicetak : {{ now()->format('d/m/Y H:i') }}";

    QRCode.toCanvas(document.getElementById('qrCanvas'), qrData, {
        width: 90,
        margin: 1,
        color: { dark: '#1e2a3a', light: '#ffffff' }
    });
</script>
</body>
</html>