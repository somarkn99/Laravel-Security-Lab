<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * SECURITY TRAINING LAB - AdminMiddleware
 *
 * TRAINING: This middleware EXISTS but is NOT applied to admin routes in web.php.
 * The routes use inline checks instead. This is the correct middleware to use,
 * but it's not being used correctly (not registered on the right routes).
 *
 * The fix: Apply this middleware to all admin routes in web.php.
 */
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * GOOD: This is the correct way to do admin checks - in middleware.
     * BAD: It's not actually applied to all admin routes.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // TRAINING NOTE: Using a single consistent role check
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Administrator access required.');
        }

        return $next($request);
    }
}
