<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Permintaan;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InventoriWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function seedMasterBarang(int $stok = 10): Barang
    {
        $kategori = Kategori::create(['nama' => 'Elektronik']);
        $supplier = Supplier::create(['nama' => 'PT Uji Supplier']);

        return Barang::create([
            'kode_barang' => 'BRG-TEST-01',
            'nama' => 'Laptop Uji',
            'kategori_id' => $kategori->id,
            'supplier_id' => $supplier->id,
            'stok' => $stok,
            'satuan' => 'unit',
        ]);
    }

    public function test_role_middleware_restricts_master_and_report_routes(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $manajer = User::factory()->create(['role' => User::ROLE_MANAJER]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($staff)->get(route('kategoris.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('laporan.index'))->assertForbidden();

        $this->actingAs($manajer)->get(route('kategoris.index'))->assertForbidden();
        $this->actingAs($manajer)->get(route('laporan.index'))->assertOk();

        $this->actingAs($admin)->get(route('kategoris.index'))->assertOk();
        $this->actingAs($admin)->get(route('laporan.index'))->assertOk();
    }

    public function test_staff_cannot_access_or_delete_other_staff_permintaan(): void
    {
        Storage::fake('local');

        $staff1 = User::factory()->create(['role' => User::ROLE_STAFF]);
        $staff2 = User::factory()->create(['role' => User::ROLE_STAFF]);
        $barang = $this->seedMasterBarang(10);

        $this->actingAs($staff1)->post(route('permintaans.store'), [
            'tanggal_permintaan' => now()->toDateString(),
            'keperluan' => 'Kebutuhan divisi operasional',
            'berkas_pendukung' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 2],
            ],
        ])->assertRedirect();

        $permintaan = Permintaan::firstOrFail();

        $this->actingAs($staff2)->get(route('permintaans.show', $permintaan))->assertForbidden();
        $this->actingAs($staff2)->get(route('permintaans.berkas', $permintaan))->assertForbidden();
        $this->actingAs($staff2)->delete(route('permintaans.destroy', $permintaan))->assertForbidden();
    }

    public function test_full_permintaan_workflow_deducts_stock_and_supports_pdf_export(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $manajer = User::factory()->create(['role' => User::ROLE_MANAJER]);
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $barang = $this->seedMasterBarang(10);

        // 1. Staff mengajukan permintaan
        $this->actingAs($staff)->post(route('permintaans.store'), [
            'tanggal_permintaan' => now()->toDateString(),
            'keperluan' => 'Pengadaan laptop unit baru',
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 3],
            ],
        ])->assertRedirect();

        $permintaan = Permintaan::firstOrFail();
        $this->assertSame(Permintaan::STATUS_DIAJUKAN, $permintaan->status);

        // 2. Manajer memverifikasi
        $this->actingAs($manajer)->patch(route('permintaans.status', $permintaan), [
            'aksi' => 'verifikasi',
            'catatan_verifikasi' => 'Dokumen lengkap',
        ])->assertRedirect();
        $this->assertSame(Permintaan::STATUS_DIVERIFIKASI, $permintaan->fresh()->status);

        // 3. Manajer menyetujui
        $this->actingAs($manajer)->patch(route('permintaans.status', $permintaan), [
            'aksi' => 'setujui',
            'catatan_verifikasi' => 'Silakan ambil di gudang',
        ])->assertRedirect();
        $this->assertSame(Permintaan::STATUS_DISETUJUI, $permintaan->fresh()->status);

        // 4. Admin menyelesaikan -> stok berkurang secara atomik
        $this->actingAs($admin)->patch(route('permintaans.status', $permintaan), [
            'aksi' => 'selesai',
        ])->assertRedirect();

        $this->assertSame(Permintaan::STATUS_SELESAI, $permintaan->fresh()->status);
        $this->assertSame(7, $barang->fresh()->stok);

        // 5. Export PDF laporan berhasil
        $response = $this->actingAs($manajer)->get(route('laporan.pdf', [
            'status' => Permintaan::STATUS_SELESAI,
        ]));
        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }

    public function test_soft_delete_and_admin_restore(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $barang = $this->seedMasterBarang(5);

        $this->actingAs($staff)->post(route('permintaans.store'), [
            'tanggal_permintaan' => now()->toDateString(),
            'keperluan' => 'Tes arsip',
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 1],
            ],
        ]);

        $permintaan = Permintaan::firstOrFail();

        $this->actingAs($staff)->delete(route('permintaans.destroy', $permintaan))->assertRedirect();
        $this->assertSoftDeleted('permintaans', ['id' => $permintaan->id]);

        $this->actingAs($admin)->patch(route('permintaans.restore', $permintaan->id))->assertRedirect();
        $this->assertNotSoftDeleted('permintaans', ['id' => $permintaan->id]);
    }
}
