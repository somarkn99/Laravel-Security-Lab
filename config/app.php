<?php

use Illuminate\Support\Facades\Facade;

return [

    /*
    |--------------------------------------------------------------------------
    | SECURITY TRAINING LAB - Application Configuration
    |--------------------------------------------------------------------------
    | Training annotations are added throughout this file.
    |--------------------------------------------------------------------------
    */

    'name' => env('APP_NAME', 'Laravel Security Lab'),

    /*
    | VULNERABILITY: APP_ENV is set to 'local' in .env.
    | In production this MUST be 'production'.
    | Setting it to 'local' or 'development' in production enables
    | certain debug behaviors and disables some security checks.
    */
    'env' => env('APP_ENV', 'production'),

    /*
    | VULNERABILITY: APP_DEBUG=true is set in .env.
    | This is the single most dangerous configuration mistake in production.
    | It exposes stack traces, environment variables, and application internals.
    | ALWAYS set APP_DEBUG=false in production.
    */
    'debug' => (bool) env('APP_DEBUG', false),

    'url' => env('APP_URL', 'http://localhost'),

    'timezone' => 'UTC',

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    | VULNERABILITY: APP_KEY is set to a weak, predictable value in .env.
    | See README section 3 for the full impact of a weak APP_KEY.
    */
    'key' => env('APP_KEY'),

    'cipher' => 'AES-256-CBC',

    'maintenance' => ['driver' => 'file'],

    'providers' => [
        Illuminate\Auth\AuthServiceProvider::class,
        Illuminate\Broadcasting\BroadcastServiceProvider::class,
        Illuminate\Bus\BusServiceProvider::class,
        Illuminate\Cache\CacheServiceProvider::class,
        Illuminate\Foundation\Providers\ConsoleSupportServiceProvider::class,
        Illuminate\Cookie\CookieServiceProvider::class,
        Illuminate\Database\DatabaseServiceProvider::class,
        Illuminate\Encryption\EncryptionServiceProvider::class,
        Illuminate\Filesystem\FilesystemServiceProvider::class,
        Illuminate\Foundation\Providers\FoundationServiceProvider::class,
        Illuminate\Hashing\HashServiceProvider::class,
        Illuminate\Mail\MailServiceProvider::class,
        Illuminate\Notifications\NotificationServiceProvider::class,
        Illuminate\Pagination\PaginationServiceProvider::class,
        Illuminate\Pipeline\PipelineServiceProvider::class,
        Illuminate\Queue\QueueServiceProvider::class,
        Illuminate\Redis\RedisServiceProvider::class,
        Illuminate\Auth\Passwords\PasswordResetServiceProvider::class,
        Illuminate\Session\SessionServiceProvider::class,
        Illuminate\Translation\TranslationServiceProvider::class,
        Illuminate\Validation\ValidationServiceProvider::class,
        Illuminate\View\ViewServiceProvider::class,
        App\Providers\AppServiceProvider::class,
    ],

    'aliases' => Facade::defaultAliases()->merge([
        // Custom aliases can go here
    ])->toArray(),

];
