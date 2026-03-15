<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * SECURITY TRAINING LAB - DebugController
 *
 * VULNERABILITY: This controller exposes sensitive debug information.
 * TRAINING: Debug endpoints MUST be removed or protected in production.
 * This demonstrates what happens when debug mode is carelessly left on.
 */
class DebugController extends Controller
{
    /**
     * Expose environment and configuration details.
     *
     * VULNERABILITY: Exposes environment variables, PHP config, and server info.
     * TRAINING: This is exactly the kind of information an attacker wants.
     * APP_DEBUG=true + an unhandled exception achieves the same effect.
     */
    public function index(Request $request)
    {
        // INTENTIONALLY INSECURE FOR TRAINING: Never expose this in production
        $debugInfo = [
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'app_key_partial' => substr(config('app.key'), 0, 20) . '...',
            'db_connection' => config('database.default'),
            'db_host' => config('database.connections.mysql.host'),
            'db_database' => config('database.connections.mysql.database'),
            'db_username' => config('database.connections.mysql.username'),
            'php_version' => PHP_VERSION,
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'loaded_extensions' => get_loaded_extensions(),
            'session_driver' => config('session.driver'),
            'cache_driver' => config('cache.default'),
            'request_ip' => $request->ip(),
            'request_headers' => $request->headers->all(),
        ];

        return view('debug.index', compact('debugInfo'));
    }

    /**
     * Trigger an unhandled exception to show Laravel debug screen.
     *
     * VULNERABILITY: With APP_DEBUG=true, this shows full stack trace including env vars.
     * TRAINING: In production with APP_DEBUG=false, users would see a generic 500 page.
     * With APP_DEBUG=true, they see the full application internals.
     */
    public function triggerError()
    {
        // INTENTIONALLY INSECURE FOR TRAINING: This will show the full debug screen
        // when APP_DEBUG=true
        throw new \RuntimeException(
            'This is an intentional training error. ' .
            'Notice how APP_DEBUG=true exposes stack traces, file paths, and environment variables!'
        );
    }
}
