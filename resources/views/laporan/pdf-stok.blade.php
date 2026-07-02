<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang</title>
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
        .text-center { text-align:center; }
        .print-btn { position:fixed;top:10px;right:10px;padding:6px 14px;
                     background:#3b82f6;color:#fff;border:none;border-radius:6px;cursor:pointer; }
        @media print { .print-btn { display:none; } }
    </style>
</head>
<body>
<button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
<h2>LAPORAN STOK BARANG</h2>
<p class="sub">Dicetak pada {{ now()->format('d F Y H:i') }} — Klosset</p>
<table>
    <thead>
        <tr>
            <th>#</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th>
            <th>Satuan</th><th class="text-center">Stok</th><th class="text-center">Min</th>
            <th class="text-end">Harga Beli</th><th class="text-end">Nilai Stok</th><th class="text-center">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($barangs as $i => $b)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $b->kode_barang }}</td>
            <td>{{ $b->nama_barang }}</td>
            <td>{{ $b->kategori->nama_kategori }}</td>
            <td class="text-center">{{ strtoupper($b->satuan) }}</td>
            <td class="text-center">{{ $b->stok }}</td>
            <td class="text-center">{{ $b->stok_minimum }}</td>
            <td class="text-end">Rp {{ number_format($b->harga_beli,0,',','.') }}</td>
            <td class="text-end">Rp {{ number_format($b->stok * $b->harga_beli,0,',','.') }}</td>
            <td class="text-center">{{ ucfirst($b->status_stok) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="8" class="text-end" style="font-weight:700;">Total Nilai Stok</td>
            <td class="text-end" style="font-weight:700;">
                Rp {{ number_format($barangs->sum(fn($b)=>$b->stok*$b->harga_beli),0,',','.') }}
            </td>
            <td></td>
        </tr>
    </tfoot>
</table>
</body>
</html>