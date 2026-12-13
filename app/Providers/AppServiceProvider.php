<?php

namespace App\Providers;

use App\Models\Permintaan;
use App\Models\User;
use App\Policies\PermintaanPolicy;
use Illuminate\Support\Facades\Gate;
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
    }
}
