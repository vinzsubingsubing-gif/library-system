<?php

namespace App\Providers;

use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\{Event, Gate, Log};
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Security log channel -> storage/logs/security-YYYY-MM-DD.log
        config(['logging.channels.security' => [
            'driver' => 'daily',
            'path'   => storage_path('logs/security.log'),
            'level'  => 'warning',
            'days'   => 30,
        ]]);

        // RBAC gate
        Gate::define('admin', fn ($u) => $u->isAdmin());

        // Strong passwords (12+, mixed case, numbers, symbols). Breach-check sa production lang (kailangan ng internet).
        Password::defaults(fn () => Password::min(12)->letters()->mixedCase()->numbers()->symbols()
            ->when(app()->isProduction(), fn ($rule) => $rule->uncompromised()));

        // Log failed logins
        Event::listen(Failed::class, function ($e) {
            Log::channel('security')->warning('Failed login', [
                'email' => $e->credentials['email'] ?? null,
                'ip'    => request()->ip(),
                'ua'    => request()->userAgent(),
            ]);
        });
    }
}
