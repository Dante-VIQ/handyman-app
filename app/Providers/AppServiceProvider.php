<?php

namespace App\Providers;

use App\Models\User;
use App\View\Components\Button;
use Spatie\Permission\Models\Role;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Services\CalendarServiceManager;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CalendarServiceManager::class, function ($app) {
            return new CalendarServiceManager();
        });

        // Alias for convenience
        $this->app->alias(CalendarServiceManager::class, 'calendar');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
            // Links, canonicals and the sitemap always use the APP_URL host
            URL::forceRootUrl(config('app.url'));
        }

        // Public forms send email and write to the database: limit abuse per IP
        RateLimiter::for('booking-submit', fn (Request $r) => [
            Limit::perMinute(5)->by($r->ip()),
            Limit::perDay(30)->by($r->ip()),
        ]);
        RateLimiter::for('booking-lookup', fn (Request $r) => Limit::perMinute(60)->by($r->ip()));
        RateLimiter::for('booking-manage', fn (Request $r) => Limit::perMinute(10)->by($r->ip()));

        // New accounts get the default (least-privileged) role. Elevated roles
        // (master / engineer) are granted only by `php artisan roles:sync`
        // or by an engineer through the admin UI - never by registering an email.
        User::created(function (User $user) {
            $defaultRole = config('roles.default', 'user');

            $user->assignRole(Role::findOrCreate($defaultRole, 'web'));
        });

        Blade::component('button', \App\View\Components\Button::class);
    }
}
