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
        'verifikasi' => [[Permintaan::STATUS_DIAJUKAN], Permintaan::STATUS_DIVERIFIKASI],
        'setujui' => [[Permintaan::STATUS_DIVERIFIKASI], Permintaan::STATUS_DISETUJUI],
        'tolak' => [[Permintaan::STATUS_DIAJUKAN, Permintaan::STATUS_DIVERIFIKASI], Permintaan::STATUS_DITOLAK],
        'selesai' => [[Permintaan::STATUS_DISETUJUI], Permintaan::STATUS_SELESAI],
        'ajukan_pengembalian' => [[Permintaan::STATUS_SELESAI], Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN],
        'konfirmasi_pengembalian' => [[Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN], Permintaan::STATUS_DIKEMBALIKAN],
    ];

    /**
     * Buat pengajuan permintaan baru beserta detail barang dalam satu transaksi database.
     */
    public function createPermintaan(User $user, array $data, ?UploadedFile $berkas = null): Permintaan
    {
        $berkasPath = $berkas?->store('permintaans', 'local');

        try {
            return DB::transaction(function () use ($user, $data, $berkasPath): Permintaan {
                $attachData = $this->lockAndPrepareItems($data['items']);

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
     * Perbarui pengajuan permintaan yang masih berstatus diajukan beserta detail barangnya.
     */
    public function updatePermintaan(Permintaan $permintaan, array $data, ?UploadedFile $berkas = null): Permintaan
    {
        $newBerkasPath = $berkas?->store('permintaans', 'local');
        $oldBerkasPath = $permintaan->berkas_pendukung;

        try {
            $updated = DB::transaction(function () use ($permintaan, $data, $newBerkasPath): Permintaan {
                $locked = Permintaan::whereKey($permintaan->id)->lockForUpdate()->firstOrFail();

                if ($locked->status !== Permintaan::STATUS_DIAJUKAN) {
                    throw ValidationException::withMessages([
                        'status' => 'Hanya permintaan berstatus diajukan yang dapat diubah.',
                    ]);
                }

                $attachData = $this->lockAndPrepareItems($data['items']);

                $updates = [
                    'tanggal_permintaan' => $data['tanggal_permintaan'],
                    'keperluan' => $data['keperluan'],
                ];

                if ($newBerkasPath) {
                    $updates['berkas_pendukung'] = $newBerkasPath;
                }

                $locked->update($updates);
                $locked->barangs()->sync($attachData);

                return $locked->fresh(['user', 'barangs']);
            });

            if ($newBerkasPath && $oldBerkasPath) {
                Storage::disk('local')->delete($oldBerkasPath);
            }

            return $updated;
        } catch (\Throwable $e) {
            if ($newBerkasPath) {
                Storage::disk('local')->delete($newBerkasPath);
            }
            throw $e;
        }
    }

    /**
     * Jalankan transisi status berjenjang, kurangi stok saat selesai, dan kembalikan stok saat dikembalikan.
     */
    public function transitionStatus(
        Permintaan $permintaan,
        User $actor,
        string $aksi,
        ?string $catatanVerifikasi = null,
        ?string $catatanPengembalian = null,
    ): Permintaan {
        if (! isset(self::TRANSITION_MAP[$aksi])) {
            throw ValidationException::withMessages(['aksi' => 'Aksi status tidak valid.']);
        }

        [$allowedStatuses, $targetStatus] = self::TRANSITION_MAP[$aksi];

        return DB::transaction(function () use ($permintaan, $actor, $aksi, $allowedStatuses, $targetStatus, $catatanVerifikasi, $catatanPengembalian): Permintaan {
            $locked = Permintaan::with('barangs')
                ->whereKey($permintaan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($locked->status, $allowedStatuses, true)) {
                throw ValidationException::withMessages([
                    'status' => "Permintaan berstatus '{$locked->status}' tidak dapat diproses ke tahap '{$targetStatus}'.",
                ]);
            }

            if ($aksi === 'selesai') {
                $this->adjustStock($locked, decrement: true);
            } elseif ($aksi === 'konfirmasi_pengembalian') {
                $this->adjustStock($locked, decrement: false);
            }

            $updates = ['status' => $targetStatus];

            if ($catatanVerifikasi !== null && $catatanVerifikasi !== '') {
                $updates['catatan_verifikasi'] = $catatanVerifikasi;
            }

            if ($catatanPengembalian !== null && $catatanPengembalian !== '') {
                $updates['catatan_pengembalian'] = $catatanPengembalian;
            }

            if ($aksi === 'verifikasi') {
                $updates['verified_by'] = $actor->id;
                $updates['verified_at'] = now();
            } elseif (in_array($aksi, ['setujui', 'tolak'], true)) {
                $updates['approved_by'] = $actor->id;
                $updates['approved_at'] = now();
            } elseif ($aksi === 'selesai') {
                $updates['completed_at'] = now();
            } elseif ($aksi === 'ajukan_pengembalian') {
                $updates['return_requested_by'] = $actor->id;
                $updates['return_requested_at'] = now();
            } elseif ($aksi === 'konfirmasi_pengembalian') {
                $updates['returned_by'] = $actor->id;
                $updates['returned_at'] = now();
            }

            $locked->update($updates);

            return $locked->fresh(['user', 'barangs', 'verifier', 'approver', 'returnRequester', 'returnConfirmer']);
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

    /**
     * Kunci baris barang dan pastikan stok cukup sebelum menyimpan pengajuan/perubahan.
     */
    private function lockAndPrepareItems(array $rawItems): array
    {
        $items = collect($rawItems);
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

        return $attachData;
    }

    /**
     * Kurangi atau kembalikan stok seluruh barang pada permintaan secara atomik.
     */
    private function adjustStock(Permintaan $permintaan, bool $decrement): void
    {
        $barangIds = $permintaan->barangs->pluck('id');
        $barangs = Barang::whereIn('id', $barangIds)->lockForUpdate()->get()->keyBy('id');

        foreach ($permintaan->barangs as $item) {
            $barang = $barangs->get($item->id);
            $qty = (int) $item->pivot->jumlah;

            if (! $barang) {
                continue;
            }

            if ($decrement) {
                if ($barang->stok < $qty) {
                    throw ValidationException::withMessages([
                        'status' => "Stok {$item->nama} tidak mencukupi untuk penyerahan (tersedia: {$barang->stok}, dibutuhkan: {$qty}).",
                    ]);
                }
                $barang->decrement('stok', $qty);
            } else {
                $barang->increment('stok', $qty);
            }
        }
    }
}
