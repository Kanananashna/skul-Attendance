<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Ensure the user is authenticated.
        if (!$request->user()) {
            abort(401, 'Unauthenticated.');
        }

        $user = $request->user();

        // Block inactive teacher accounts.
        if ($user->role === 'teacher' && $user->status !== 'active') {
            auth()->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Your teacher account has been deactivated. Please contact the administrator.',
                ]);
        }

        // Check whether the user's role is permitted.
        if (!in_array($user->role, $roles, true)) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}