<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforcePasswordRotationMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        if ($request->routeIs('password.expired.*', 'logout', 'verification.*')) {
            return $next($request);
        }

        $rotationDays = (int) config('safety.password.rotation_days', 90);

        $isExpired = $user->must_change_password
            || $user->password_changed_at === null
            || $user->password_changed_at->lt(now()->subDays($rotationDays));

        if ($isExpired) {
            return redirect()->route('password.expired.edit');
        }

        return $next($request);
    }
}
