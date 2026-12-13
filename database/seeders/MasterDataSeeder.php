<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama' => 'Elektronik', 'deskripsi' => 'Perangkat elektronik dan komputer kantor'],
            ['nama' => 'Alat Tulis Kantor', 'deskripsi' => 'Kebutuhan ATK harian operasional'],
            ['nama' => 'Jaringan', 'deskripsi' => 'Perangkat jaringan dan konektivitas'],
            ['nama' => 'Perlengkapan Ruang', 'deskripsi' => 'Peralatan pendukung ruang rapat dan kerja'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::updateOrCreate(['nama' => $kategori['nama']], $kategori);
        }

        $suppliers = [
            [
                'nama' => 'PT Nusantara Teknologi',
                'telepon' => '021-5550101',
                'email' => 'sales@nusantaratek.test',
                'alamat' => 'Jl. Jend. Sudirman No. 12, Jakarta',
            ],
            [
                'nama' => 'CV Mitra Kertas Mandiri',
                'telepon' => '022-7204411',
                'email' => 'order@mitrakertas.test',
                'alamat' => 'Jl. Asia Afrika No. 45, Bandung',
            ],
            [
                'nama' => 'PT Sentra Jaringan Prima',
                'telepon' => '031-8432210',
                'email' => 'cs@sentrajaringan.test',
                'alamat' => 'Jl. Ahmad Yani No. 88, Surabaya',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(['nama' => $supplier['nama']], $supplier);
        }

        $kategoriMap = Kategori::pluck('id', 'nama');
        $supplierMap = Supplier::pluck('id', 'nama');

        $barangs = [
            [
                'kode_barang' => 'BRG-001',
                'nama' => 'Laptop Operasional 14"',
                'kategori_id' => $kategoriMap['Elektronik'],
                'supplier_id' => $supplierMap['PT Nusantara Teknologi'],
                'stok' => 12,
                'satuan' => 'unit',
                'deskripsi' => 'Laptop kerja standar divisi operasional.',
            ],
            [
                'kode_barang' => 'BRG-002',
                'nama' => 'Monitor LED 24 Inch',
                'kategori_id' => $kategoriMap['Elektronik'],
                'supplier_id' => $supplierMap['PT Nusantara Teknologi'],
                'stok' => 15,
                'satuan' => 'unit',
                'deskripsi' => 'Monitor IPS Full HD untuk workstation.',
            ],
            [
                'kode_barang' => 'BRG-003',
                'nama' => 'Kertas HVS A4 80gr',
                'kategori_id' => $kategoriMap['Alat Tulis Kantor'],
                'supplier_id' => $supplierMap['CV Mitra Kertas Mandiri'],
                'stok' => 60,
                'satuan' => 'rim',
                'deskripsi' => 'Kertas cetak ukuran A4.',
            ],
            [
                'kode_barang' => 'BRG-004',
                'nama' => 'Spidol Papan Tulis Hitam',
                'kategori_id' => $kategoriMap['Alat Tulis Kantor'],
                'supplier_id' => $supplierMap['CV Mitra Kertas Mandiri'],
                'stok' => 45,
                'satuan' => 'pcs',
                'deskripsi' => 'Spidol whiteboard isi ulang.',
            ],
            [
                'kode_barang' => 'BRG-005',
                'nama' => 'Router Gigabit Dual-Band',
                'kategori_id' => $kategoriMap['Jaringan'],
                'supplier_id' => $supplierMap['PT Sentra Jaringan Prima'],
                'stok' => 8,
                'satuan' => 'unit',
                'deskripsi' => 'Router kantor untuk lantai operasional.',
            ],
            [
                'kode_barang' => 'BRG-006',
                'nama' => 'Kabel LAN Cat6 (Roll 100m)',
                'kategori_id' => $kategoriMap['Jaringan'],
                'supplier_id' => $supplierMap['PT Sentra Jaringan Prima'],
                'stok' => 10,
                'satuan' => 'roll',
                'deskripsi' => 'Kabel UTP Cat6 standar gedung.',
            ],
            [
                'kode_barang' => 'BRG-007',
                'nama' => 'Proyektor Ruang Rapat',
                'kategori_id' => $kategoriMap['Perlengkapan Ruang'],
                'supplier_id' => $supplierMap['PT Nusantara Teknologi'],
                'stok' => 4,
                'satuan' => 'unit',
                'deskripsi' => 'Proyektor HDMI 3600 lumens.',
            ],
            [
                'kode_barang' => 'BRG-008',
                'nama' => 'Tinta Printer Hitam Botol',
                'kategori_id' => $kategoriMap['Alat Tulis Kantor'],
                'supplier_id' => $supplierMap['CV Mitra Kertas Mandiri'],
                'stok' => 25,
                'satuan' => 'botol',
                'deskripsi' => 'Tinta refill printer inkjet.',
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::updateOrCreate(['kode_barang' => $barang['kode_barang']], $barang);
        }
    }
}
