<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerPolicies();

        // Admin gates
        Gate::define('manage-gallery', function ($user) {
            return $user->hasRole('admin');
        });

        Gate::define('view-admin-dashboard', function ($user) {
            return $user->hasRole('admin');
        });

        Gate::define('create-park-staff', function ($user) {
            return $user->hasRole('admin');
        });

        Gate::define('delete-park-staff', function ($user) {
            return $user->hasRole('admin');
        });
    }
}