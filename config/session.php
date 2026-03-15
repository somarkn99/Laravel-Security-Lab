<?php

use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| SECURITY TRAINING LAB - Session Configuration
|--------------------------------------------------------------------------
| Every setting below has a training annotation.
| See config/session_training_notes.php for extended notes.
|--------------------------------------------------------------------------
*/

return [

    /*
    | Session Driver
    | VULNERABILITY: 'file' driver stores sessions as plaintext files on disk.
    | In production, use 'database' or 'redis' with proper access controls.
    | File sessions can be read by anyone with server filesystem access.
    */
    'driver' => env('SESSION_DRIVER', 'file'),

    /*
    | Session Lifetime
    | TRAINING: 120 minutes (2 hours) is a long idle timeout.
    | Consider shorter lifetimes for sensitive applications.
    | Also implement absolute session timeout separate from idle timeout.
    */
    'lifetime' => env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    'encrypt' => env('SESSION_ENCRYPT', false),

    'files' => storage_path('framework/sessions'),

    'connection' => env('SESSION_CONNECTION'),

    'table' => env('SESSION_TABLE', 'sessions'),

    'store' => env('SESSION_STORE'),

    'lottery' => [2, 100],

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug(env('APP_NAME', 'laravel'), '_').'_session'
    ),

    'path' => env('SESSION_PATH', '/'),

    'domain' => env('SESSION_DOMAIN'),

    /*
    | VULNERABILITY: SESSION_SECURE_COOKIE is false (no HTTPS in this training lab).
    | In production: SESSION_SECURE_COOKIE=true (requires HTTPS)
    | Without this, session cookies are sent over plaintext HTTP.
    | An attacker on the same network can intercept them (e.g., on public Wi-Fi).
    */
    'secure' => env('SESSION_SECURE_COOKIE', false),

    /*
    | GOOD DEFAULT: http_only is true.
    | This prevents JavaScript from accessing session cookies.
    | Mitigates XSS-based session hijacking.
    | NEVER change this to false.
    */
    'http_only' => env('SESSION_HTTP_ONLY', true),

    /*
    | TRAINING: 'lax' is a reasonable default.
    | Prevents cross-site request sending of cookies in most cases.
    | 'strict' is more secure but can break some legitimate cross-site flows.
    | 'none' requires secure=true and is for cross-origin embedding only.
    */
    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

];
