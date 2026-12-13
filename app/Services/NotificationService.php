<?php

namespace App\Services;

use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Support\Collection;

class NotificationService
{
    public function forUser(User $user): Collection
    {
        $query = Permintaan::with('user')->latest('updated_at');

        if ($user->hasRole(User::ROLE_MANAJER)) {
            $query->whereIn('status', [
                Permintaan::STATUS_DIAJUKAN,
                Permintaan::STATUS_DIVERIFIKASI,
                Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN,
            ]);
        } elseif ($user->hasRole(User::ROLE_ADMIN)) {
            $query->whereIn('status', [
                Permintaan::STATUS_DIAJUKAN,
                Permintaan::STATUS_DIVERIFIKASI,
                Permintaan::STATUS_DISETUJUI,
                Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN,
            ]);
        } else {
            $query->where('user_id', $user->id)
                ->whereIn('status', [
                    Permintaan::STATUS_DIVERIFIKASI,
                    Permintaan::STATUS_DISETUJUI,
                    Permintaan::STATUS_DITOLAK,
                    Permintaan::STATUS_SELESAI,
                    Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN,
                    Permintaan::STATUS_DIKEMBALIKAN,
                ]);
        }

        return $query->limit(8)->get()->map(function (Permintaan $item) use ($user): array {
            return [
                'id' => $item->id,
                'kode_permintaan' => $item->kode_permintaan,
                'status' => $item->status,
                'status_label' => str_replace('_', ' ', $item->status),
                'keperluan' => $item->keperluan,
                'pemohon' => $item->user->name,
                'keterangan' => $this->describeForRole($item, $user),
                'waktu' => $item->updated_at->diffForHumans(),
                'updated_at' => $item->updated_at->toIso8601String(),
                'detail_url' => route('permintaans.show', $item),
            ];
        })->values();
    }

    private function describeForRole(Permintaan $item, User $user): string
    {
        if ($user->hasRole(User::ROLE_MANAJER)) {
            return match ($item->status) {
                Permintaan::STATUS_DIAJUKAN => 'Perlu verifikasi Anda',
                Permintaan::STATUS_DIVERIFIKASI => 'Perlu keputusan setujui / tolak',
                Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN => 'Pengajuan pengembalian barang',
                default => $item->keperluan,
            };
        }

        if ($user->hasRole(User::ROLE_ADMIN)) {
            return match ($item->status) {
                Permintaan::STATUS_DIAJUKAN => 'Pengajuan baru — perlu verifikasi',
                Permintaan::STATUS_DIVERIFIKASI => 'Terverifikasi — perlu persetujuan',
                Permintaan::STATUS_DISETUJUI => 'Siap diserahkan ke pemohon',
                Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN => 'Perlu konfirmasi pengembalian barang',
                default => $item->keperluan,
            };
        }

        return match ($item->status) {
            Permintaan::STATUS_DIVERIFIKASI => 'Sudah diverifikasi Manajer',
            Permintaan::STATUS_DISETUJUI => 'Disetujui — silakan ambil di Admin',
            Permintaan::STATUS_DITOLAK => 'Ditolak: '.($item->catatan_verifikasi ?: 'lihat detail'),
            Permintaan::STATUS_SELESAI => 'Barang diserahkan (dapat diajukan pengembalian)',
            Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN => 'Pengembalian menunggu konfirmasi Admin',
            Permintaan::STATUS_DIKEMBALIKAN => 'Barang sudah dikonfirmasi kembali',
            default => $item->keperluan,
        };
    }
}
