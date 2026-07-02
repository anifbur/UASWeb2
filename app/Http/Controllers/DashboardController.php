<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\DetailBarangKeluar;
use App\Models\DetailBarangMasuk;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang     = Barang::count();
        $totalKategori   = Kategori::count();
        $totalSupplier   = Supplier::count();
        $totalPengguna   = User::count();
        $barangStokRendah = Barang::whereRaw('stok <= stok_minimum')->count();
        $barangHabis     = Barang::where('stok', 0)->count();

        $totalBarangMasukBulanIni = BarangMasuk::whereMonth('tanggal_masuk', now()->month)
                                                ->whereYear('tanggal_masuk', now()->year)
                                                ->count();

        $totalBarangKeluarBulanIni = BarangKeluar::whereMonth('tanggal_keluar', now()->month)
                                                  ->whereYear('tanggal_keluar', now()->year)
                                                  ->count();

        $nilaiStokTotal = Barang::selectRaw('SUM(stok * harga_beli) as total')
                                ->value('total') ?? 0;

        $chartData     = $this->getChartBarangMasukKeluar();
        $chartKategori = $this->getChartStokPerKategori();

        $barangStokRendahList = Barang::with('kategori')
                                      ->whereRaw('stok <= stok_minimum')
                                      ->where('is_active', true)
                                      ->orderBy('stok')
                                      ->limit(10)
                                      ->get();

        $transaksiTerbaru = BarangMasuk::with(['supplier', 'user'])
                                       ->orderBy('created_at', 'desc')
                                       ->limit(5)
                                       ->get();

        return view('dashboard.index', compact(
            'totalBarang', 'totalKategori', 'totalSupplier', 'totalPengguna',
            'barangStokRendah', 'barangHabis',
            'totalBarangMasukBulanIni', 'totalBarangKeluarBulanIni',
            'nilaiStokTotal', 'chartData', 'chartKategori',
            'barangStokRendahList', 'transaksiTerbaru'
        ));
    }

    private function getChartBarangMasukKeluar(): array
    {
        $labels = [];
        $dataMasuk = [];
        $dataKeluar = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');

            $masuk = DetailBarangMasuk::whereHas('barangMasuk', function ($q) use ($date) {
                $q->whereMonth('tanggal_masuk', $date->month)
                  ->whereYear('tanggal_masuk', $date->year);
            })->sum('jumlah');

            $keluar = DetailBarangKeluar::whereHas('barangKeluar', function ($q) use ($date) {
                $q->whereMonth('tanggal_keluar', $date->month)
                  ->whereYear('tanggal_keluar', $date->year);
            })->sum('jumlah');

            $dataMasuk[]  = (int) $masuk;
            $dataKeluar[] = (int) $keluar;
        }

        return compact('labels', 'dataMasuk', 'dataKeluar');
    }

    private function getChartStokPerKategori(): array
    {
        $data = Kategori::withSum('barangs', 'stok')
                        ->having('barangs_sum_stok', '>', 0)
                        ->get();

        $labels = $data->pluck('nama_kategori')->toArray();
        $values = $data->pluck('barangs_sum_stok')->toArray();

        return compact('labels', 'values');
    }
}