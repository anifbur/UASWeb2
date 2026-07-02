<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['kode' => 'KAT-ELK', 'nama' => 'Elektronik',       'desk' => 'Perangkat elektronik dan gadget'],
            ['kode' => 'KAT-ATK', 'nama' => 'Alat Tulis Kantor', 'desk' => 'Perlengkapan tulis dan kantor'],
            ['kode' => 'KAT-FRN', 'nama' => 'Furnitur',          'desk' => 'Perabot dan furnitur kantor'],
            ['kode' => 'KAT-KBR', 'nama' => 'Kebersihan',        'desk' => 'Produk kebersihan dan sanitasi'],
            ['kode' => 'KAT-KMP', 'nama' => 'Komputer',          'desk' => 'Hardware dan aksesori komputer'],
            ['kode' => 'KAT-JRN', 'nama' => 'Jaringan',          'desk' => 'Peralatan jaringan dan telekomunikasi'],
            ['kode' => 'KAT-MKN', 'nama' => 'Mesin Kantor',      'desk' => 'Printer, scanner, fotokopi, dll'],
        ];

        foreach ($kategoris as $k) {
            Kategori::create([
                'kode_kategori' => $k['kode'],
                'nama_kategori' => $k['nama'],
                'deskripsi'     => $k['desk'],
                'is_active'     => true,
            ]);
        }
    }
}