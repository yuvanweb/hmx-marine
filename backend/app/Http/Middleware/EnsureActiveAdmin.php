<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin area guard: authenticated, still active, and (optionally) holding a role.
 * Usage: ->middleware('admin') or ->middleware('admin:admin').
 */
class EnsureActiveAdmin
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->withErrors(['email' => 'Your session has ended. Sign in again.']);
        }

        if ($roles !== [] && ! in_array($user->role, $roles, true)) {
            abort(403);
        }

        $response = $next($request);
        // Admin pages hold client PII — never cache them in shared or browser caches.
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
