<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PermintaanSeeder extends Seeder
{
    public function run(): void
    {
        $staff1 = User::where('email', 'staff@inventori.test')->firstOrFail();
        $staff2 = User::where('email', 'staff2@inventori.test')->firstOrFail();
        $manajer = User::where('email', 'manajer@inventori.test')->firstOrFail();

        $brg1 = Barang::where('kode_barang', 'BRG-003')->firstOrFail();
        $brg2 = Barang::where('kode_barang', 'BRG-004')->firstOrFail();
        $brg3 = Barang::where('kode_barang', 'BRG-005')->firstOrFail();
        $brg4 = Barang::where('kode_barang', 'BRG-008')->firstOrFail();

        $samples = [
            [
                'kode_permintaan' => 'REQ-202612-001',
                'user_id' => $staff1->id,
                'tanggal_permintaan' => now()->subDays(5)->toDateString(),
                'keperluan' => 'Kebutuhan cetak laporan bulanan divisi administrasi.',
                'status' => Permintaan::STATUS_SELESAI,
                'catatan_verifikasi' => 'Disetujui sesuai kebutuhan operasional.',
                'verified_by' => $manajer->id,
                'verified_at' => now()->subDays(4),
                'approved_by' => $manajer->id,
                'approved_at' => now()->subDays(4),
                'completed_at' => now()->subDays(3),
                'items' => [
                    $brg1->id => ['jumlah' => 5],
                    $brg4->id => ['jumlah' => 2],
                ],
            ],
            [
                'kode_permintaan' => 'REQ-202612-002',
                'user_id' => $staff1->id,
                'tanggal_permintaan' => now()->subDays(2)->toDateString(),
                'keperluan' => 'Perbaikan konektivitas jaringan ruang rapat lantai 2.',
                'status' => Permintaan::STATUS_DISETUJUI,
                'catatan_verifikasi' => 'Segera ambil di gudang melalui admin.',
                'verified_by' => $manajer->id,
                'verified_at' => now()->subDay(),
                'approved_by' => $manajer->id,
                'approved_at' => now()->subDay(),
                'completed_at' => null,
                'items' => [
                    $brg3->id => ['jumlah' => 1],
                ],
            ],
            [
                'kode_permintaan' => 'REQ-202612-003',
                'user_id' => $staff2->id,
                'tanggal_permintaan' => now()->subDay()->toDateString(),
                'keperluan' => 'Pengadaan spidol dan kertas untuk pelatihan karyawan baru.',
                'status' => Permintaan::STATUS_DIVERIFIKASI,
                'catatan_verifikasi' => 'Berkas lengkap, menunggu persetujuan akhir.',
                'verified_by' => $manajer->id,
                'verified_at' => now()->subHours(6),
                'approved_by' => null,
                'approved_at' => null,
                'completed_at' => null,
                'items' => [
                    $brg1->id => ['jumlah' => 3],
                    $brg2->id => ['jumlah' => 6],
                ],
            ],
            [
                'kode_permintaan' => 'REQ-202612-004',
                'user_id' => $staff1->id,
                'tanggal_permintaan' => now()->toDateString(),
                'keperluan' => 'Stok cadangan ATK tim layanan pelanggan.',
                'status' => Permintaan::STATUS_DIAJUKAN,
                'catatan_verifikasi' => null,
                'verified_by' => null,
                'verified_at' => null,
                'approved_by' => null,
                'approved_at' => null,
                'completed_at' => null,
                'items' => [
                    $brg2->id => ['jumlah' => 4],
                    $brg4->id => ['jumlah' => 1],
                ],
            ],
        ];

        foreach ($samples as $sample) {
            $items = $sample['items'];
            unset($sample['items']);

            $permintaan = Permintaan::withTrashed()->updateOrCreate(
                ['kode_permintaan' => $sample['kode_permintaan']],
                $sample,
            );

            $permintaan->barangs()->sync($items);
        }
    }
}
