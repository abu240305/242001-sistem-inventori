<?php

namespace App\Providers;

use App\Models\Permintaan;
use App\Models\User;
use App\Policies\PermintaanPolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Permintaan::class, PermintaanPolicy::class);

        Gate::define('kelola-master', fn (User $user) => $user->hasRole(User::ROLE_ADMIN));
        Gate::define('lihat-laporan', fn (User $user) => $user->hasRole(User::ROLE_ADMIN, User::ROLE_MANAJER));

        View::composer('layouts.app', function ($view): void {
            $user = Auth::user();
            if (! $user) {
                $view->with('headerNotifications', collect());

                return;
            }

            $query = Permintaan::with('user')->latest('updated_at');

            if ($user->hasRole(User::ROLE_MANAJER)) {
                $query->whereIn('status', [Permintaan::STATUS_DIAJUKAN, Permintaan::STATUS_DIVERIFIKASI]);
            } elseif ($user->hasRole(User::ROLE_ADMIN)) {
                $query->where('status', Permintaan::STATUS_DISETUJUI);
            } else {
                $query->where('user_id', $user->id)
                    ->whereIn('status', [
                        Permintaan::STATUS_DIVERIFIKASI,
                        Permintaan::STATUS_DISETUJUI,
                        Permintaan::STATUS_DITOLAK,
                        Permintaan::STATUS_SELESAI,
                    ]);
            }

            $view->with('headerNotifications', $query->limit(6)->get());
        });
    }
}
