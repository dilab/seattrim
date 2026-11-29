<?php

namespace App\Providers;

use App\Http\Middleware\EnsureCurrentOrganization;
use App\Models\Organization;
use App\Models\User;
use App\Tenancy\Tenancy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Cashier\Cashier;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Tenancy::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        Cashier::useCustomerModel(Organization::class);

        // Platform-level admin area (/admin), separate from the per-organization roles.
        Gate::define('superAdmin', fn (User $user): bool => $user->isSuperAdmin());

        // Livewire action requests (/livewire/update) skip route middleware unless it's
        // persistent; without this, component actions run with no current organization.
        Livewire::addPersistentMiddleware([EnsureCurrentOrganization::class]);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): Password => Password::min(8));
    }
}
