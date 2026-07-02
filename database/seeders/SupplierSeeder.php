<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'kode'    => 'SUP-001',
                'nama'    => 'PT Sumber Jaya Abadi',
                'email'   => 'info@sumberjaya.com',
                'phone'   => '021-5551001',
                'alamat'  => 'Jl. Industri No. 12, Kawasan MM2100',
                'kota'    => 'Bekasi',
                'kontak'  => 'Pak Herman',
            ],
            [
                'kode'    => 'SUP-002',
                'nama'    => 'CV Maju Bersama',
                'email'   => 'sales@majubersama.co.id',
                'phone'   => '022-5552002',
                'alamat'  => 'Jl. Raya Cimahi No. 88',
                'kota'    => 'Bandung',
                'kontak'  => 'Bu Rini',
            ],
            [
                'kode'    => 'SUP-003',
                'nama'    => 'PT Global Tech Nusantara',
                'email'   => 'order@globaltech.id',
                'phone'   => '021-5553003',
                'alamat'  => 'Gedung Cyber Lt. 5, Jl. Rasuna Said',
                'kota'    => 'Jakarta Selatan',
                'kontak'  => 'Pak Dodi',
            ],
            [
                'kode'    => 'SUP-004',
                'nama'    => 'UD Sejahtera Mandiri',
                'email'   => 'ud.sejahtera@gmail.com',
                'phone'   => '031-5554004',
                'alamat'  => 'Jl. Rungkut Industri No. 23',
                'kota'    => 'Surabaya',
                'kontak'  => 'Bu Lestari',
            ],
            [
                'kode'    => 'SUP-005',
                'nama'    => 'PT Karya Prima Sentosa',
                'email'   => 'procurement@karyaprima.com',
                'phone'   => '024-5555005',
                'alamat'  => 'Jl. Pemuda No. 150',
                'kota'    => 'Semarang',
                'kontak'  => 'Pak Agus',
            ],
        ];

        foreach ($suppliers as $s) {
            Supplier::create([
                'kode_supplier'  => $s['kode'],
                'nama_supplier'  => $s['nama'],
                'email'          => $s['email'],
                'phone'          => $s['phone'],
                'alamat'         => $s['alamat'],
                'kota'           => $s['kota'],
                'kontak_person'  => $s['kontak'],
                'is_active'      => true,
            ]);
        }
    }
}