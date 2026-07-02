<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // =====================
    // LAPORAN STOK
    // =====================
    public function stok(Request $request)
    {
        $query = Barang::with('kategori');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_barang', 'like', "%{$request->search}%")
                  ->orWhere('kode_barang', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status_stok')) {
            match ($request->status_stok) {
                'habis'  => $query->where('stok', 0),
                'rendah' => $query->whereRaw('stok <= stok_minimum')->where('stok', '>', 0),
                'aman'   => $query->whereRaw('stok > stok_minimum'),
                default  => null,
            };
        }

        $totalBarang  = Barang::count();
        $stokAman     = Barang::whereRaw('stok > stok_minimum')->count();
        $stokRendah   = Barang::whereRaw('stok <= stok_minimum')->where('stok', '>', 0)->count();
        $stokHabis    = Barang::where('stok', 0)->count();
        $kategoris    = Kategori::orderBy('nama_kategori')->get();

        $barangs = $query->orderBy('nama_barang')->paginate(15)->withQueryString();

        return view('laporan.stok', compact(
            'barangs', 'kategoris',
            'totalBarang', 'stokAman', 'stokRendah', 'stokHabis'
        ));
    }

    // =====================
    // LAPORAN MASUK
    // =====================
    public function masuk(Request $request)
    {
        $query = BarangMasuk::with(['supplier', 'user', 'details']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('no_transaksi', 'like', "%{$request->search}%")
                  ->orWhere('no_faktur', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $dari    = $request->get('tanggal_dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai  = $request->get('tanggal_sampai', now()->format('Y-m-d'));
        $query->whereBetween('tanggal_masuk', [$dari, $sampai]);

        $totalTransaksi = (clone $query)->count();
        $totalNilai     = (clone $query)->sum('total_harga');
        $totalItem      = \App\Models\DetailBarangMasuk::whereHas('barangMasuk', function ($q) use ($dari, $sampai) {
            $q->whereBetween('tanggal_masuk', [$dari, $sampai]);
        })->sum('jumlah');

        $suppliers    = Supplier::orderBy('nama_supplier')->get();
        $barangMasuks = $query->orderBy('tanggal_masuk', 'desc')->paginate(15)->withQueryString();

        return view('laporan.masuk', compact(
            'barangMasuks', 'suppliers',
            'totalTransaksi', 'totalNilai', 'totalItem'
        ));
    }

    // =====================
    // LAPORAN KELUAR
    // =====================
    public function keluar(Request $request)
    {
        $query = BarangKeluar::with(['user', 'details']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('no_transaksi', 'like', "%{$request->search}%")
                  ->orWhere('penerima', 'like', "%{$request->search}%")
                  ->orWhere('departemen', 'like', "%{$request->search}%");
            });
        }

        $dari   = $request->get('tanggal_dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->get('tanggal_sampai', now()->format('Y-m-d'));
        $query->whereBetween('tanggal_keluar', [$dari, $sampai]);

        $totalTransaksi = (clone $query)->count();
        $totalNilai     = (clone $query)->sum('total_harga');
        $totalItem      = \App\Models\DetailBarangKeluar::whereHas('barangKeluar', function ($q) use ($dari, $sampai) {
            $q->whereBetween('tanggal_keluar', [$dari, $sampai]);
        })->sum('jumlah');
        $totalPenerima  = (clone $query)->distinct('penerima')->count('penerima');

        $barangKeluars = $query->orderBy('tanggal_keluar', 'desc')->paginate(15)->withQueryString();

        return view('laporan.keluar', compact(
            'barangKeluars',
            'totalTransaksi', 'totalNilai', 'totalItem', 'totalPenerima'
        ));
    }

    // =====================
    // CETAK
    // =====================
    public function cetakMasuk($id)
    {
        $barangMasuk = BarangMasuk::with(['supplier', 'user', 'details.barang.kategori'])
                                  ->findOrFail($id);
        return view('laporan.cetak-masuk', compact('barangMasuk'));
    }

    public function cetakKeluar($id)
    {
        $barangKeluar = BarangKeluar::with(['user', 'details.barang.kategori'])
                                    ->findOrFail($id);
        return view('laporan.cetak-keluar', compact('barangKeluar'));
    }

    // =====================
    // EXPORT EXCEL
    // =====================
    public function exportStokExcel(Request $request)
    {
        $query = Barang::with('kategori');
        $this->applyStokFilter($query, $request);
        $barangs = $query->orderBy('nama_barang')->get();

        $filename = 'laporan-stok-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($barangs) {
            $file = fopen('php://output', 'w');
            // BOM untuk Excel agar bisa baca UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, ['No','Kode Barang','Nama Barang','Kategori','Satuan','Stok','Stok Min','Harga Beli','Nilai Stok','Status']);

            foreach ($barangs as $i => $b) {
                fputcsv($file, [
                    $i + 1,
                    $b->kode_barang,
                    $b->nama_barang,
                    $b->kategori->nama_kategori,
                    strtoupper($b->satuan),
                    $b->stok,
                    $b->stok_minimum,
                    $b->harga_beli,
                    $b->stok * $b->harga_beli,
                    ucfirst($b->status_stok),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportMasukExcel(Request $request)
    {
        $dari   = $request->get('tanggal_dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->get('tanggal_sampai', now()->format('Y-m-d'));

        $barangMasuks = BarangMasuk::with(['supplier', 'user'])
                                   ->whereBetween('tanggal_masuk', [$dari, $sampai])
                                   ->orderBy('tanggal_masuk')
                                   ->get();

        $filename = 'laporan-masuk-' . now()->format('Ymd-His') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($barangMasuks) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, ['No','No Transaksi','Tanggal','Supplier','No Faktur','Total Harga','Status','Petugas']);

            foreach ($barangMasuks as $i => $bm) {
                fputcsv($file, [
                    $i + 1,
                    $bm->no_transaksi,
                    $bm->tanggal_masuk->format('d/m/Y'),
                    $bm->supplier->nama_supplier,
                    $bm->no_faktur ?? '-',
                    $bm->total_harga,
                    ucfirst($bm->status),
                    $bm->user->name,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportKeluarExcel(Request $request)
    {
        $dari   = $request->get('tanggal_dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->get('tanggal_sampai', now()->format('Y-m-d'));

        $barangKeluars = BarangKeluar::with(['user'])
                                     ->whereBetween('tanggal_keluar', [$dari, $sampai])
                                     ->orderBy('tanggal_keluar')
                                     ->get();

        $filename = 'laporan-keluar-' . now()->format('Ymd-His') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($barangKeluars) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, ['No','No Transaksi','Tanggal','Penerima','Departemen','Keperluan','Total Nilai','Status','Petugas']);

            foreach ($barangKeluars as $i => $bk) {
                fputcsv($file, [
                    $i + 1,
                    $bk->no_transaksi,
                    $bk->tanggal_keluar->format('d/m/Y'),
                    $bk->penerima ?? '-',
                    $bk->departemen ?? '-',
                    $bk->keperluan ?? '-',
                    $bk->total_harga,
                    ucfirst($bk->status),
                    $bk->user->name,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // =====================
    // EXPORT PDF (print view)
    // =====================
    public function exportStokPdf(Request $request)
    {
        $query = Barang::with('kategori');
        $this->applyStokFilter($query, $request);
        $barangs   = $query->orderBy('nama_barang')->get();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('laporan.pdf-stok', compact('barangs', 'kategoris'));
    }

    public function exportMasukPdf(Request $request)
    {
        $dari   = $request->get('tanggal_dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->get('tanggal_sampai', now()->format('Y-m-d'));

        $barangMasuks = BarangMasuk::with(['supplier', 'user', 'details'])
                                   ->whereBetween('tanggal_masuk', [$dari, $sampai])
                                   ->orderBy('tanggal_masuk')
                                   ->get();

        $totalNilai = $barangMasuks->sum('total_harga');

        return view('laporan.pdf-masuk', compact('barangMasuks', 'totalNilai', 'dari', 'sampai'));
    }

    public function exportKeluarPdf(Request $request)
    {
        $dari   = $request->get('tanggal_dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->get('tanggal_sampai', now()->format('Y-m-d'));

        $barangKeluars = BarangKeluar::with(['user', 'details'])
                                     ->whereBetween('tanggal_keluar', [$dari, $sampai])
                                     ->orderBy('tanggal_keluar')
                                     ->get();

        $totalNilai = $barangKeluars->sum('total_harga');

        return view('laporan.pdf-keluar', compact('barangKeluars', 'totalNilai', 'dari', 'sampai'));
    }

    // =====================
    // HELPER
    // =====================
    private function applyStokFilter($query, Request $request)
    {
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_barang', 'like', "%{$request->search}%")
                  ->orWhere('kode_barang', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status_stok')) {
            match ($request->status_stok) {
                'habis'  => $query->where('stok', 0),
                'rendah' => $query->whereRaw('stok <= stok_minimum')->where('stok', '>', 0),
                'aman'   => $query->whereRaw('stok > stok_minimum'),
                default  => null,
            };
        }
    }
}