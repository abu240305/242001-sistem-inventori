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

        $this->actingAs($staff1)->getJson(route('permintaans.show', $permintaan))
            ->assertOk()
            ->assertJsonPath('kode_permintaan', $permintaan->kode_permintaan)
            ->assertJsonPath('berkas_is_image', false);

        $this->actingAs($staff1)->get(route('permintaans.berkas.preview', $permintaan))->assertOk();

        $this->actingAs($staff2)->get(route('permintaans.show', $permintaan))->assertForbidden();
        $this->actingAs($staff2)->getJson(route('permintaans.show', $permintaan))->assertForbidden();
        $this->actingAs($staff2)->get(route('permintaans.berkas', $permintaan))->assertForbidden();
        $this->actingAs($staff2)->get(route('permintaans.berkas.preview', $permintaan))->assertForbidden();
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

    public function test_soft_delete_restore_and_permanent_delete_in_trash(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $staff1 = User::factory()->create(['role' => User::ROLE_STAFF]);
        $staff2 = User::factory()->create(['role' => User::ROLE_STAFF]);
        $barang = $this->seedMasterBarang(5);

        $this->actingAs($staff1)->post(route('permintaans.store'), [
            'tanggal_permintaan' => now()->toDateString(),
            'keperluan' => 'Tes arsip dan hapus permanen',
            'berkas_pendukung' => UploadedFile::fake()->create('lampiran.pdf', 100, 'application/pdf'),
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 1],
            ],
        ]);

        $permintaan = Permintaan::firstOrFail();
        $berkasPath = $permintaan->berkas_pendukung;
        Storage::disk('local')->assertExists($berkasPath);

        // Soft delete -> masuk ke Trash
        $this->actingAs($staff1)->delete(route('permintaans.destroy', $permintaan))->assertRedirect();
        $this->assertSoftDeleted('permintaans', ['id' => $permintaan->id]);

        // Staff 1 melihat di Trash, Staff 2 tidak bisa melihat/revert/hapus permanen milik Staff 1
        $this->actingAs($staff1)->get(route('permintaans.trash'))->assertOk()->assertSee($permintaan->kode_permintaan);
        $this->actingAs($staff2)->get(route('permintaans.trash'))->assertOk()->assertDontSee($permintaan->kode_permintaan);
        $this->actingAs($staff2)->patch(route('permintaans.restore', $permintaan->id))->assertForbidden();
        $this->actingAs($staff2)->delete(route('permintaans.force-delete', $permintaan->id))->assertForbidden();

        // Admin atau pemilik dapat mengembalikan (revert)
        $this->actingAs($admin)->patch(route('permintaans.restore', $permintaan->id))->assertRedirect(route('permintaans.trash'));
        $this->assertNotSoftDeleted('permintaans', ['id' => $permintaan->id]);

        // Soft delete lagi lalu hapus permanen oleh pemilik -> data DB dan file lampiran hilang
        $this->actingAs($staff1)->delete(route('permintaans.destroy', $permintaan))->assertRedirect();
        $this->actingAs($staff1)->delete(route('permintaans.force-delete', $permintaan->id))->assertRedirect(route('permintaans.trash'));

        $this->assertDatabaseMissing('permintaans', ['id' => $permintaan->id]);
        $this->assertDatabaseMissing('detail_permintaans', ['permintaan_id' => $permintaan->id]);
        Storage::disk('local')->assertMissing($berkasPath);
    }

    public function test_staff_can_update_diajukan_permintaan_and_cannot_update_others(): void
    {
        $staff1 = User::factory()->create(['role' => User::ROLE_STAFF]);
        $staff2 = User::factory()->create(['role' => User::ROLE_STAFF]);
        $barang = $this->seedMasterBarang(10);

        $this->actingAs($staff1)->post(route('permintaans.store'), [
            'tanggal_permintaan' => now()->toDateString(),
            'keperluan' => 'Keperluan awal',
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 2],
            ],
        ])->assertRedirect();

        $permintaan = Permintaan::firstOrFail();

        $this->actingAs($staff2)->put(route('permintaans.update', $permintaan), [
            'tanggal_permintaan' => now()->toDateString(),
            'keperluan' => 'Coba ubah milik orang lain',
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 1],
            ],
        ])->assertForbidden();

        $this->actingAs($staff1)->put(route('permintaans.update', $permintaan), [
            'tanggal_permintaan' => now()->toDateString(),
            'keperluan' => 'Keperluan diperbarui',
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 4],
            ],
        ])->assertRedirect();

        $permintaan->refresh();
        $this->assertSame('Keperluan diperbarui', $permintaan->keperluan);
        $this->assertSame(4, (int) $permintaan->barangs()->first()->pivot->jumlah);
    }

    public function test_return_request_and_confirmation_restores_stock_and_updates_notifications(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $manajer = User::factory()->create(['role' => User::ROLE_MANAJER]);
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $barang = $this->seedMasterBarang(10);

        $this->actingAs($staff)->post(route('permintaans.store'), [
            'tanggal_permintaan' => now()->toDateString(),
            'keperluan' => 'Pinjam laptop proyek',
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 3],
            ],
        ])->assertRedirect();

        $permintaan = Permintaan::firstOrFail();

        // Notification endpoint untuk Manajer harus menampilkan pengajuan baru
        $this->actingAs($manajer)->getJson(route('notifications.index'))
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('items.0.kode_permintaan', $permintaan->kode_permintaan);

        $this->actingAs($manajer)->patch(route('permintaans.status', $permintaan), ['aksi' => 'verifikasi']);
        $this->actingAs($manajer)->patch(route('permintaans.status', $permintaan), ['aksi' => 'setujui']);
        $this->actingAs($admin)->patch(route('permintaans.status', $permintaan), ['aksi' => 'selesai']);
        $this->assertSame(7, $barang->fresh()->stok);

        // Staff (peminjam) mengajukan pengembalian
        $this->actingAs($staff)->patch(route('permintaans.status', $permintaan), [
            'aksi' => 'ajukan_pengembalian',
            'catatan_pengembalian' => 'Barang dikembalikan lengkap',
        ])->assertRedirect();
        $this->assertSame(Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN, $permintaan->fresh()->status);

        // Notification endpoint untuk Admin menampilkan pengajuan pengembalian
        $this->actingAs($admin)->getJson(route('notifications.index'))
            ->assertOk()
            ->assertJsonPath('items.0.status', Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN);

        // Admin mengonfirmasi barang kembali -> stok kembali 10
        $this->actingAs($admin)->patch(route('permintaans.status', $permintaan), [
            'aksi' => 'konfirmasi_pengembalian',
            'catatan_pengembalian' => 'Kondisi baik',
        ])->assertRedirect();

        $this->assertSame(Permintaan::STATUS_DIKEMBALIKAN, $permintaan->fresh()->status);
        $this->assertSame(10, $barang->fresh()->stok);
    }

    public function test_admin_has_full_workflow_access(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $barang = $this->seedMasterBarang(8);

        $this->actingAs($staff)->post(route('permintaans.store'), [
            'tanggal_permintaan' => now()->toDateString(),
            'keperluan' => 'Tes akses penuh admin',
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 2],
            ],
        ])->assertRedirect();

        $permintaan = Permintaan::firstOrFail();

        $this->actingAs($admin)->patch(route('permintaans.status', $permintaan), ['aksi' => 'verifikasi'])->assertRedirect();
        $this->actingAs($admin)->patch(route('permintaans.status', $permintaan), ['aksi' => 'setujui'])->assertRedirect();
        $this->actingAs($admin)->patch(route('permintaans.status', $permintaan), ['aksi' => 'selesai'])->assertRedirect();

        $this->assertSame(Permintaan::STATUS_SELESAI, $permintaan->fresh()->status);
        $this->assertSame(6, $barang->fresh()->stok);
    }

    public function test_manager_can_reject_directly_from_diajukan_with_reason(): void
    {
        $manajer = User::factory()->create(['role' => User::ROLE_MANAJER]);
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $barang = $this->seedMasterBarang(5);

        $this->actingAs($staff)->post(route('permintaans.store'), [
            'tanggal_permintaan' => now()->toDateString(),
            'keperluan' => 'Pengajuan belum lengkap',
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 1],
            ],
        ])->assertRedirect();

        $permintaan = Permintaan::firstOrFail();

        $this->actingAs($manajer)->patch(route('permintaans.status', $permintaan), [
            'aksi' => 'tolak',
            'catatan_verifikasi' => 'Lampiran surat belum dilampirkan',
        ])->assertRedirect();

        $this->assertSame(Permintaan::STATUS_DITOLAK, $permintaan->fresh()->status);
        $this->assertSame('Lampiran surat belum dilampirkan', $permintaan->fresh()->catatan_verifikasi);
    }
}
