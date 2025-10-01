<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::define('isBroker', function($user){
            return $user->role->name == 'broker';
        });
        Gate::define('isOrganization', function($user){
            return $user->role->name == 'organization';
        });
        Gate::define('isHR', function($user){
            return $user->role->name == 'hr';
        });
        Gate::define('isEmployee', function($user){
            return $user->role->name == 'employee';
        });
    }
}
