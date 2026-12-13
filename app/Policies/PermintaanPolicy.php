<?php

namespace App\Policies;

use App\Models\Permintaan;
use App\Models\User;

class PermintaanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAJER, User::ROLE_STAFF);
    }

    public function view(User $user, Permintaan $permintaan): bool
    {
        if ($user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAJER)) {
            return true;
        }

        return $permintaan->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(User::ROLE_STAFF, User::ROLE_ADMIN);
    }

    public function update(User $user, Permintaan $permintaan): bool
    {
        if ($permintaan->status !== Permintaan::STATUS_DIAJUKAN) {
            return false;
        }

        return $user->hasRole(User::ROLE_ADMIN) || $permintaan->user_id === $user->id;
    }

    public function verify(User $user, Permintaan $permintaan): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAJER)
            && $permintaan->status === Permintaan::STATUS_DIAJUKAN;
    }

    public function decide(User $user, Permintaan $permintaan): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAJER)
            && $permintaan->status === Permintaan::STATUS_DIVERIFIKASI;
    }

    public function reject(User $user, Permintaan $permintaan): bool
    {
        return $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAJER)
            && in_array($permintaan->status, [Permintaan::STATUS_DIAJUKAN, Permintaan::STATUS_DIVERIFIKASI], true);
    }

    public function complete(User $user, Permintaan $permintaan): bool
    {
        return $user->hasRole(User::ROLE_ADMIN)
            && $permintaan->status === Permintaan::STATUS_DISETUJUI;
    }

    public function requestReturn(User $user, Permintaan $permintaan): bool
    {
        if ($permintaan->status !== Permintaan::STATUS_SELESAI) {
            return false;
        }

        return $user->hasRole(User::ROLE_ADMIN) || $permintaan->user_id === $user->id;
    }

    public function confirmReturn(User $user, Permintaan $permintaan): bool
    {
        return $user->hasRole(User::ROLE_ADMIN)
            && $permintaan->status === Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN;
    }

    public function delete(User $user, Permintaan $permintaan): bool
    {
        if (in_array($permintaan->status, [
            Permintaan::STATUS_SELESAI,
            Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN,
            Permintaan::STATUS_DIKEMBALIKAN,
        ], true)) {
            return false;
        }

        if ($user->hasRole(User::ROLE_ADMIN)) {
            return true;
        }

        return $permintaan->user_id === $user->id
            && in_array($permintaan->status, [Permintaan::STATUS_DIAJUKAN, Permintaan::STATUS_DITOLAK], true);
    }

    public function restore(User $user, Permintaan $permintaan): bool
    {
        if ($user->hasRole(User::ROLE_ADMIN)) {
            return true;
        }

        return $user->hasRole(User::ROLE_STAFF) && $permintaan->user_id === $user->id;
    }

    public function forceDelete(User $user, Permintaan $permintaan): bool
    {
        if (in_array($permintaan->status, [
            Permintaan::STATUS_SELESAI,
            Permintaan::STATUS_PENGAJUAN_PENGEMBALIAN,
            Permintaan::STATUS_DIKEMBALIKAN,
        ], true)) {
            return false;
        }

        return $this->restore($user, $permintaan);
    }
}
