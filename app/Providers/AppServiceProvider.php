<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Observers\ActivityObserver;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\User;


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
        // Register model observers for audit trail
        Pembayaran::observe(ActivityObserver::class);
        Siswa::observe(ActivityObserver::class);
        User::observe(ActivityObserver::class);
    }
}
