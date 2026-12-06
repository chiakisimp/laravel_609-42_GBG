<?php

namespace App\Providers;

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
        Gate::define('create-game', function ($user) {
            return $user->is_admin;
        });

        Gate::define('edit-game', function ($user) {
            return $user->is_admin;
        });

        Gate::define('delete-game', function ($user) {
            return $user->is_admin;
        });

        Gate::define('manage-moves', function ($user)  {
            return $user->is_admin;
        });
    }
}
