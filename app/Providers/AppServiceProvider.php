<?php

namespace App\Providers;

use App\Enums\AuditAction;
use App\Models\Document;
use App\Models\User;
use App\Models\ValidationRequest;
use App\Policies\DocumentPolicy;
use App\Policies\UserPolicy;
use App\Policies\ValidationRequestPolicy;
use App\Services\Audit\AuditLogger;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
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
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Document::class, DocumentPolicy::class);
        Gate::policy(ValidationRequest::class, ValidationRequestPolicy::class);

        Paginator::useBootstrapFive();

        if (config('safety.force_https') && app()->isProduction()) {
            URL::forceScheme('https');
        }

        RateLimiter::for('login', function (Request $request): Limit {
            $limit = (int) config('safety.login.max_attempts', 5);
            $decayMinutes = (int) config('safety.login.decay_minutes', 10);
            $email = (string) $request->input('email');

            return Limit::perMinutes($decayMinutes, $limit)->by($email.$request->ip());
        });

        Password::defaults(function (): Password {
            return Password::min((int) config('safety.password.min_length', 10))
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised();
        });

        Event::listen(Login::class, function (Login $event): void {
            $event->user->forceFill([
                'last_login_at' => now(),
            ])->saveQuietly();

            app(AuditLogger::class)->log(
                AuditAction::LOGIN,
                $event->user,
                null,
                ['email' => $event->user->email]
            );
        });

        Event::listen(Logout::class, function (Logout $event): void {
            if ($event->user) {
                app(AuditLogger::class)->log(
                    AuditAction::LOGOUT,
                    $event->user,
                    null,
                    ['email' => $event->user->email]
                );
            }
        });

        Event::listen(Failed::class, function (Failed $event): void {
            app(AuditLogger::class)->log(
                AuditAction::FAILED_LOGIN,
                null,
                null,
                ['email' => $event->credentials['email'] ?? null]
            );
        });
    }
}
