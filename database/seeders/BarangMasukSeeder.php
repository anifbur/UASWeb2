<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangMasukSeeder extends Seeder
{
    public function run(): void
    {
        $admin    = User::where('role', 'admin')->first();
        $petugas  = User::where('role', 'petugas')->first();
        $sup1     = Supplier::where('kode_supplier', 'SUP-001')->first();
        $sup2     = Supplier::where('kode_supplier', 'SUP-002')->first();
        $sup3     = Supplier::where('kode_supplier', 'SUP-003')->first();

        $transaksis = [
            [
                'no'         => 'BM-20240101-0001',
                'supplier'   => $sup1->id,
                'user'       => $admin->id,
                'tanggal'    => '2024-01-05',
                'no_faktur'  => 'INV/2024/001',
                'ket'        => 'Pembelian awal tahun',
                'details'    => [
                    ['kode'=>'BRG-001','qty'=>5,'harga'=>8500000],
                    ['kode'=>'BRG-002','qty'=>20,'harga'=>150000],
                    ['kode'=>'BRG-003','qty'=>10,'harga'=>280000],
                ],
            ],
            [
                'no'         => 'BM-20240201-0001',
                'supplier'   => $sup2->id,
                'user'       => $petugas->id,
                'tanggal'    => '2024-02-10',
                'no_faktur'  => 'INV/2024/055',
                'ket'        => 'Restok ATK',
                'details'    => [
                    ['kode'=>'BRG-011','qty'=>50,'harga'=>45000],
                    ['kode'=>'BRG-012','qty'=>20,'harga'=>18000],
                    ['kode'=>'BRG-015','qty'=>30,'harga'=>8500],
                ],
            ],
            [
                'no'         => 'BM-20240301-0001',
                'supplier'   => $sup3->id,
                'user'       => $admin->id,
                'tanggal'    => '2024-03-15',
                'no_faktur'  => 'GTN/2024/078',
                'ket'        => 'Pengadaan perangkat jaringan',
                'details'    => [
                    ['kode'=>'BRG-007','qty'=>3,'harga'=>450000],
                    ['kode'=>'BRG-005','qty'=>2,'harga'=>5500000],
                    ['kode'=>'BRG-006','qty'=>4,'harga'=>1200000],
                ],
            ],
            [
                'no'         => 'BM-20240401-0001',
                'supplier'   => $sup1->id,
                'user'       => $petugas->id,
                'tanggal'    => '2024-04-20',
                'no_faktur'  => 'INV/2024/102',
                'ket'        => 'Pembelian printer & tinta',
                'details'    => [
                    ['kode'=>'BRG-009','qty'=>3,'harga'=>1350000],
                    ['kode'=>'BRG-010','qty'=>20,'harga'=>35000],
                ],
            ],
        ];

        foreach ($transaksis as $t) {
            $total = 0;
            foreach ($t['details'] as $d) {
                $total += $d['qty'] * $d['harga'];
            }

            $bm = BarangMasuk::create([
                'no_transaksi'  => $t['no'],
                'supplier_id'   => $t['supplier'],
                'user_id'       => $t['user'],
                'tanggal_masuk' => $t['tanggal'],
                'no_faktur'     => $t['no_faktur'],
                'keterangan'    => $t['ket'],
                'total_harga'   => $total,
                'status'        => 'diterima',
            ]);

            foreach ($t['details'] as $d) {
                $barang = Barang::where('kode_barang', $d['kode'])->first();
                DetailBarangMasuk::create([
                    'barang_masuk_id' => $bm->id,
                    'barang_id'       => $barang->id,
                    'jumlah'          => $d['qty'],
                    'harga_satuan'    => $d['harga'],
                    'subtotal'        => $d['qty'] * $d['harga'],
                ]);
                // Update stok barang
                $barang->increment('stok', $d['qty']);
            }
        }
    }
}