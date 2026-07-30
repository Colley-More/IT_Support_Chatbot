<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;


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
        //Admin Permissions
        Gate::define('manage-users', function(User $user) { return $user->isAdmin(); });
        Gate::define('view-reports', function(User $user) { return $user->isAdmin(); });
        Gate::define('manage-tickets', function(User $user) { return $user->isAdmin(); });
        Gate::define('manage-FAQs', function(User $user) { return $user->isAdmin(); });

        //Agent Permissions
        Gate::define('view-tickets', function(User $user) { return in_array($user->role, ['admin', 'agent']); });
        Gate::define('update-tickets', function(User $user) { return in_array($user->role, ['admin', 'agent']); });
        Gate::define('resolve-tickets', function(User $user) { return in_array($user->role, ['admin', 'agent']); });
        Gate::define('manage-knowledge-base', function(User $user) { return in_array($user->role, ['admin', 'agent']); });

        //End-user permissions
        Gate::define('use-chat', function(User $user) { return !is_null($user); });
        Gate::define('create-tickets', function(User $user) { return !is_null($user); });
        Gate::define('view-own-tickets', function(User $user) { return !is_null($user); });
    }
}
