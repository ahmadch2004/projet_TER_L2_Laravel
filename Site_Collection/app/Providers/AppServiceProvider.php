<?php

namespace App\Providers;

use Laravel\Sanctum\Sanctum;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Policies\AdminPolicy;
use App\Models\Collection;
use App\Models\Objet;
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
        Gate::policy(User::class, AdminPolicy::class);

        Gate::define('propre_collection', function (User $user, Collection $collection) {
            return $user->id === $collection->user_id;
        });

        Gate::define('authentifier_objet', function (User $user, Objet $objet) {
            return $user->hasRole('expert');
        });
    }
}
