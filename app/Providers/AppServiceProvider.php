<?php

namespace App\Providers;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        $this->configureDefaults();
        $this->definePermissions();
    }

    /**
     * Un "Gate" per ogni permesso di Quest (es. "gestire_orari").
     * Si usa nelle rotte con ->middleware('can:gestire_orari') e nelle viste con @can.
     * Il prof passa sempre; il subadmin solo se il prof gli ha dato quel permesso.
     */
    protected function definePermissions(): void
    {
        foreach (array_keys(User::PERMISSIONS) as $permission) {
            Gate::define($permission, fn (User $user): bool => $user->hasPermission($permission));
        }

        // Pannello admin: visibile a chi ha almeno un permesso.
        Gate::define('admin', fn (User $user): bool => $user->isAdmin() || ($user->role === 'subadmin' && ! empty($user->permissions)));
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

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
