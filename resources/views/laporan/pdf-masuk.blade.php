<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Masuk</title>
    <style>
        * { margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif;font-size:11px; }
        body { padding:20px; }
        h2 { font-size:15px;text-align:center;margin-bottom:4px; }
        p.sub { text-align:center;color:#64748b;margin-bottom:16px;font-size:10px; }
        table { width:100%;border-collapse:collapse; }
        th { background:#1e2a3a;color:#fff;padding:6px 8px;text-align:left; }
        td { padding:5px 8px;border-bottom:1px solid #e2e8f0; }
        tr:nth-child(even) td { background:#f8fafc; }
        .text-end { text-align:right; }
        .print-btn { position:fixed;top:10px;right:10px;padding:6px 14px;
                     background:#3b82f6;color:#fff;border:none;border-radius:6px;cursor:pointer; }
        @media print { .print-btn { display:none; } }
    </style>
</head>
<body>
<button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
<h2>LAPORAN BARANG MASUK</h2>
<p class="sub">Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }} — Dicetak {{ now()->format('d F Y H:i') }}</p>
<table>
    <thead>
        <tr>
            <th>#</th><th>No Transaksi</th><th>Tanggal</th><th>Supplier</th>
            <th>No Faktur</th><th>Total Item</th><th class="text-end">Total Nilai</th><th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($barangMasuks as $i => $bm)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $bm->no_transaksi }}</td>
            <td>{{ $bm->tanggal_masuk->format('d/m/Y') }}</td>
            <td>{{ $bm->supplier->nama_supplier }}</td>
            <td>{{ $bm->no_faktur ?? '-' }}</td>
            <td>{{ $bm->details->sum('jumlah') }}</td>
            <td class="text-end">Rp {{ number_format($bm->total_harga,0,',','.') }}</td>
            <td>{{ ucfirst($bm->status) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="6" class="text-end" style="font-weight:700;">Total</td>
            <td class="text-end" style="font-weight:700;">Rp {{ number_format($totalNilai,0,',','.') }}</td>
            <td></td>
        </tr>
    </tfoot>
</table>
</body>
</html>