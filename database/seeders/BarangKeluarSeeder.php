<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\DetailBarangKeluar;
use App\Models\User;
use Illuminate\Database\Seeder;

class BarangKeluarSeeder extends Seeder
{
    public function run(): void
    {
        $admin   = User::where('role', 'admin')->first();
        $petugas = User::where('role', 'petugas')->first();

        $transaksis = [
            [
                'no'        => 'BK-20240110-0001',
                'user'      => $petugas->id,
                'tanggal'   => '2024-01-10',
                'penerima'  => 'Divisi IT',
                'dept'      => 'Teknologi Informasi',
                'keperluan' => 'Setup workstation baru karyawan',
                'details'   => [
                    ['kode'=>'BRG-001','qty'=>2],
                    ['kode'=>'BRG-002','qty'=>2],
                    ['kode'=>'BRG-003','qty'=>2],
                ],
            ],
            [
                'no'        => 'BK-20240215-0001',
                'user'      => $petugas->id,
                'tanggal'   => '2024-02-15',
                'penerima'  => 'Bu Sinta',
                'dept'      => 'Administrasi',
                'keperluan' => 'Kebutuhan ATK bulanan administrasi',
                'details'   => [
                    ['kode'=>'BRG-011','qty'=>10],
                    ['kode'=>'BRG-012','qty'=>5],
                    ['kode'=>'BRG-013','qty'=>3],
                ],
            ],
            [
                'no'        => 'BK-20240320-0001',
                'user'      => $admin->id,
                'tanggal'   => '2024-03-20',
                'penerima'  => 'Ruang Rapat',
                'dept'      => 'Umum',
                'keperluan' => 'Pemasangan perangkat proyektor ruang rapat',
                'details'   => [
                    ['kode'=>'BRG-005','qty'=>1],
                    ['kode'=>'BRG-008','qty'=>15],
                ],
            ],
            [
                'no'        => 'BK-20240425-0001',
                'user'      => $petugas->id,
                'tanggal'   => '2024-04-25',
                'penerima'  => 'Pak Rudi',
                'dept'      => 'Keuangan',
                'keperluan' => 'Penggantian perangkat cetak',
                'details'   => [
                    ['kode'=>'BRG-009','qty'=>1],
                    ['kode'=>'BRG-010','qty'=>5],
                ],
            ],
        ];

        foreach ($transaksis as $t) {
            $total = 0;
            $detailData = [];

            foreach ($t['details'] as $d) {
                $barang = Barang::where('kode_barang', $d['kode'])->first();
                $subtotal = $d['qty'] * $barang->harga_jual;
                $total   += $subtotal;
                $detailData[] = [
                    'barang'    => $barang,
                    'qty'       => $d['qty'],
                    'harga'     => $barang->harga_jual,
                    'subtotal'  => $subtotal,
                ];
            }

            $bk = BarangKeluar::create([
                'no_transaksi'   => $t['no'],
                'user_id'        => $t['user'],
                'tanggal_keluar' => $t['tanggal'],
                'penerima'       => $t['penerima'],
                'departemen'     => $t['dept'],
                'keperluan'      => $t['keperluan'],
                'total_harga'    => $total,
                'status'         => 'disetujui',
            ]);

            foreach ($detailData as $d) {
                DetailBarangKeluar::create([
                    'barang_keluar_id' => $bk->id,
                    'barang_id'        => $d['barang']->id,
                    'jumlah'           => $d['qty'],
                    'harga_satuan'     => $d['harga'],
                    'subtotal'         => $d['subtotal'],
                ]);
                // Kurangi stok
                $d['barang']->decrement('stok', $d['qty']);
            }
        }
    }
}