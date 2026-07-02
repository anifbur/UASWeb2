<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $elk = Kategori::where('kode_kategori', 'KAT-ELK')->first()->id;
        $atk = Kategori::where('kode_kategori', 'KAT-ATK')->first()->id;
        $kmp = Kategori::where('kode_kategori', 'KAT-KMP')->first()->id;
        $jrn = Kategori::where('kode_kategori', 'KAT-JRN')->first()->id;
        $mkn = Kategori::where('kode_kategori', 'KAT-MKN')->first()->id;
        $kbr = Kategori::where('kode_kategori', 'KAT-KBR')->first()->id;

        $sup1 = Supplier::where('kode_supplier', 'SUP-001')->first()->id;
        $sup2 = Supplier::where('kode_supplier', 'SUP-002')->first()->id;
        $sup3 = Supplier::where('kode_supplier', 'SUP-003')->first()->id;
        $sup4 = Supplier::where('kode_supplier', 'SUP-004')->first()->id;

        $barangs = [
            // Komputer
            ['kode'=>'BRG-001','nama'=>'Laptop Dell Inspiron 15','kat'=>$kmp,'sat'=>'unit','stok'=>15,'min'=>3,'beli'=>8500000,'jual'=>9500000,'rak'=>'A1','sup'=>[$sup1,$sup3]],
            ['kode'=>'BRG-002','nama'=>'Mouse Wireless Logitech','kat'=>$kmp,'sat'=>'pcs','stok'=>50,'min'=>10,'beli'=>150000,'jual'=>200000,'rak'=>'A2','sup'=>[$sup1,$sup2]],
            ['kode'=>'BRG-003','nama'=>'Keyboard Mechanical USB','kat'=>$kmp,'sat'=>'pcs','stok'=>30,'min'=>5,'beli'=>280000,'jual'=>350000,'rak'=>'A2','sup'=>[$sup1]],
            ['kode'=>'BRG-004','nama'=>'Monitor LED 24 Inch','kat'=>$kmp,'sat'=>'unit','stok'=>8,'min'=>2,'beli'=>2200000,'jual'=>2600000,'rak'=>'A3','sup'=>[$sup3]],
            // Elektronik
            ['kode'=>'BRG-005','nama'=>'Proyektor Epson EB-X41','kat'=>$elk,'sat'=>'unit','stok'=>4,'min'=>1,'beli'=>5500000,'jual'=>6200000,'rak'=>'B1','sup'=>[$sup3]],
            ['kode'=>'BRG-006','nama'=>'UPS APC 1200VA','kat'=>$elk,'sat'=>'unit','stok'=>6,'min'=>2,'beli'=>1200000,'jual'=>1500000,'rak'=>'B2','sup'=>[$sup1,$sup3]],
            // Jaringan
            ['kode'=>'BRG-007','nama'=>'Switch TP-Link 16 Port','kat'=>$jrn,'sat'=>'unit','stok'=>5,'min'=>2,'beli'=>450000,'jual'=>600000,'rak'=>'C1','sup'=>[$sup3]],
            ['kode'=>'BRG-008','nama'=>'Kabel UTP Cat6 (per meter)','kat'=>$jrn,'sat'=>'meter','stok'=>500,'min'=>100,'beli'=>5000,'jual'=>8000,'rak'=>'C2','sup'=>[$sup2,$sup4]],
            // Mesin
            ['kode'=>'BRG-009','nama'=>'Printer Canon PIXMA G2010','kat'=>$mkn,'sat'=>'unit','stok'=>7,'min'=>2,'beli'=>1350000,'jual'=>1650000,'rak'=>'D1','sup'=>[$sup1]],
            ['kode'=>'BRG-010','nama'=>'Tinta Printer Hitam 100ml','kat'=>$mkn,'sat'=>'botol','stok'=>3,'min'=>10,'beli'=>35000,'jual'=>50000,'rak'=>'D1','sup'=>[$sup2,$sup4]],
            // ATK
            ['kode'=>'BRG-011','nama'=>'Kertas HVS A4 80gr (Rim)','kat'=>$atk,'sat'=>'rim','stok'=>120,'min'=>20,'beli'=>45000,'jual'=>58000,'rak'=>'E1','sup'=>[$sup2]],
            ['kode'=>'BRG-012','nama'=>'Pulpen Pilot BPS-GP','kat'=>$atk,'sat'=>'lusin','stok'=>40,'min'=>10,'beli'=>18000,'jual'=>25000,'rak'=>'E2','sup'=>[$sup2,$sup4]],
            ['kode'=>'BRG-013','nama'=>'Stapler Kenko 10','kat'=>$atk,'sat'=>'pcs','stok'=>15,'min'=>5,'beli'=>22000,'jual'=>32000,'rak'=>'E3','sup'=>[$sup4]],
            // Kebersihan
            ['kode'=>'BRG-014','nama'=>'Sabun Cuci Tangan 500ml','kat'=>$kbr,'sat'=>'botol','stok'=>0,'min'=>20,'beli'=>12000,'jual'=>18000,'rak'=>'F1','sup'=>[$sup4]],
            ['kode'=>'BRG-015','nama'=>'Tisu Kotak 200 lembar','kat'=>$kbr,'sat'=>'kotak','stok'=>60,'min'=>15,'beli'=>8500,'jual'=>13000,'rak'=>'F2','sup'=>[$sup4]],
        ];

        foreach ($barangs as $b) {
            $barang = Barang::create([
                'kode_barang'  => $b['kode'],
                'nama_barang'  => $b['nama'],
                'kategori_id'  => $b['kat'],
                'satuan'       => $b['sat'],
                'stok'         => $b['stok'],
                'stok_minimum' => $b['min'],
                'harga_beli'   => $b['beli'],
                'harga_jual'   => $b['jual'],
                'lokasi_rak'   => $b['rak'],
                'is_active'    => true,
            ]);

            // Attach suppliers (Many-to-Many)
            foreach ($b['sup'] as $supId) {
                $barang->suppliers()->attach($supId, [
                    'harga_supplier' => $b['beli'] * 0.9,
                    'is_preferred'   => ($supId === $b['sup'][0]),
                ]);
            }
        }
    }
}