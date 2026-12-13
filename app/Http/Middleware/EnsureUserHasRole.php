<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Usage: Route::middleware('role:admin'). Inactive accounts are logged out.
 * Without a role argument it only enforces is_active.
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active) {
            Auth::logout();

            return redirect()->route('login');
        }

        if ($roles && ! in_array($user->role->value, $roles, true)) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
