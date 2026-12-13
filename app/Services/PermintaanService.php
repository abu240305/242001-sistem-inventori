<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PermintaanService
{
    private const TRANSITION_MAP = [
        'verifikasi' => [Permintaan::STATUS_DIAJUKAN, Permintaan::STATUS_DIVERIFIKASI],
        'setujui' => [Permintaan::STATUS_DIVERIFIKASI, Permintaan::STATUS_DISETUJUI],
        'tolak' => [Permintaan::STATUS_DIVERIFIKASI, Permintaan::STATUS_DITOLAK],
        'selesai' => [Permintaan::STATUS_DISETUJUI, Permintaan::STATUS_SELESAI],
    ];

    /**
     * Buat pengajuan permintaan baru beserta detail barang dalam satu transaksi database.
     */
    public function createPermintaan(User $user, array $data, ?UploadedFile $berkas = null): Permintaan
    {
        $berkasPath = $berkas?->store('permintaans', 'local');

        try {
            return DB::transaction(function () use ($user, $data, $berkasPath): Permintaan {
                $items = collect($data['items']);
                $barangs = Barang::whereIn('id', $items->pluck('barang_id'))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $attachData = [];
                foreach ($items as $index => $item) {
                    $barang = $barangs->get((int) $item['barang_id']);
                    $jumlah = (int) $item['jumlah'];

                    if (! $barang || $barang->stok < $jumlah) {
                        throw ValidationException::withMessages([
                            "items.{$index}.jumlah" => 'Stok '.($barang?->nama ?? 'barang').' tidak mencukupi (tersedia: '.($barang?->stok ?? 0).').',
                        ]);
                    }

                    $attachData[$barang->id] = ['jumlah' => $jumlah];
                }

                $permintaan = Permintaan::create([
                    'kode_permintaan' => 'REQ-'.now()->format('Ymd').'-'.Str::upper(Str::random(4)),
                    'user_id' => $user->id,
                    'tanggal_permintaan' => $data['tanggal_permintaan'],
                    'keperluan' => $data['keperluan'],
                    'berkas_pendukung' => $berkasPath,
                    'status' => Permintaan::STATUS_DIAJUKAN,
                ]);

                $permintaan->barangs()->attach($attachData);

                return $permintaan;
            });
        } catch (\Throwable $e) {
            if ($berkasPath) {
                Storage::disk('local')->delete($berkasPath);
            }
            throw $e;
        }
    }

    /**
     * Jalankan transisi status berjenjang dan kurangi stok secara atomik saat selesai.
     */
    public function transitionStatus(Permintaan $permintaan, User $actor, string $aksi, ?string $catatan = null): Permintaan
    {
        if (! isset(self::TRANSITION_MAP[$aksi])) {
            throw ValidationException::withMessages(['aksi' => 'Aksi status tidak valid.']);
        }

        [$expectedStatus, $targetStatus] = self::TRANSITION_MAP[$aksi];

        return DB::transaction(function () use ($permintaan, $actor, $aksi, $expectedStatus, $targetStatus, $catatan): Permintaan {
            $locked = Permintaan::with('barangs')
                ->whereKey($permintaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== $expectedStatus) {
                throw ValidationException::withMessages([
                    'status' => "Permintaan berstatus '{$locked->status}' tidak dapat diproses ke tahap '{$targetStatus}'.",
                ]);
            }

            if ($aksi === 'selesai') {
                $barangIds = $locked->barangs->pluck('id');
                $barangs = Barang::whereIn('id', $barangIds)->lockForUpdate()->get()->keyBy('id');

                foreach ($locked->barangs as $item) {
                    $barang = $barangs->get($item->id);
                    $qty = (int) $item->pivot->jumlah;

                    if (! $barang || $barang->stok < $qty) {
                        throw ValidationException::withMessages([
                            'status' => "Stok {$item->nama} tidak mencukupi untuk penyerahan (tersedia: ".($barang?->stok ?? 0).", dibutuhkan: {$qty}).",
                        ]);
                    }

                    $barang->decrement('stok', $qty);
                }
            }

            $updates = ['status' => $targetStatus];

            if ($catatan !== null && $catatan !== '') {
                $updates['catatan_verifikasi'] = $catatan;
            }

            if ($aksi === 'verifikasi') {
                $updates['verified_by'] = $actor->id;
                $updates['verified_at'] = now();
            } elseif (in_array($aksi, ['setujui', 'tolak'], true)) {
                $updates['approved_by'] = $actor->id;
                $updates['approved_at'] = now();
            } elseif ($aksi === 'selesai') {
                $updates['completed_at'] = now();
            }

            $locked->update($updates);

            return $locked->fresh(['user', 'barangs', 'verifier', 'approver']);
        });
    }

    public function deletePermintaan(Permintaan $permintaan): void
    {
        $permintaan->delete();
    }

    public function restorePermintaan(Permintaan $permintaan): void
    {
        $permintaan->restore();
    }

    public function forceDeletePermintaan(Permintaan $permintaan): void
    {
        $berkasPath = $permintaan->berkas_pendukung;

        DB::transaction(function () use ($permintaan): void {
            $permintaan->barangs()->detach();
            $permintaan->forceDelete();
        });

        if ($berkasPath) {
            Storage::disk('local')->delete($berkasPath);
        }
    }
}
