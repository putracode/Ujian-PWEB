<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('isAdmin', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('isPetugas', function (User $user) {
            return $user->role === 'petugas';
        });

        Gate::define('isMasyarakat', function (User $user) {
            return $user->role === 'masyarakat';
        });

        Gate::define('isPegawai', function (User $user) {
            return $user->role === 'admin' || $user->role === 'petugas';
        });
    }
}
