<?php

namespace App\Providers;

use App\Models\AdoptionApplication;
use App\Policies\AdoptionApplicationPolicy;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     */
    protected $policies = [
        AdoptionApplication::class => AdoptionApplicationPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
        // Additional gates can be defined here.
    }
}
?>
