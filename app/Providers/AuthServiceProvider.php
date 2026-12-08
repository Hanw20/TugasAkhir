<?php

namespace App\Providers;

use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{

    protected $policies = [

    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('delete-permission', function ($user) {
            return ($user->role === 'admin')
                ? Response::allow()
                : Response::deny('Hanya admin yang diperbolehkan melakukan aksi ini.');
        });

        Gate::define('access-admin', function ($user) {
            return ($user->role === 'admin')
                ? Response::allow()
                : Response::deny('Hanya admin yang diperbolehkan mengakses halaman ini.');
        });

        Gate::define('access-kasir', function ($user) {
            return ($user->role === 'kasir')
                ? Response::allow()
                : Response::deny('Hanya kasir yang diperbolehkan mengakses halaman ini.');
        });
    }
}
