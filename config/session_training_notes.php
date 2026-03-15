<?php

/*
|--------------------------------------------------------------------------
| SECURITY TRAINING LAB - Session Configuration Notes
|--------------------------------------------------------------------------
| This file documents session security settings with training annotations.
| The real config is in config/session.php (standard Laravel file).
|
| KEY SECURITY SETTINGS TO REVIEW IN config/session.php:
|--------------------------------------------------------------------------
|
| 1. 'secure' => env('SESSION_SECURE_COOKIE', false)
|    VULNERABILITY: In this training app, HTTPS is not forced, so cookies
|    are sent over plain HTTP. In production:
|    - Set SESSION_SECURE_COOKIE=true in .env
|    - Ensure HTTPS is enforced at the server level
|    - HTTP-only cookies won't protect you if the connection is not encrypted
|
| 2. 'http_only' => true
|    GOOD DEFAULT: Laravel sets this to true by default.
|    It prevents JavaScript from accessing session cookies (mitigates XSS session theft).
|    NEVER change this to false.
|
| 3. 'same_site' => 'lax'
|    TRAINING: Laravel defaults to 'lax' which provides basic CSRF protection.
|    Options: 'strict' | 'lax' | 'none'
|    - 'strict': Best protection, but breaks cross-site navigation flows
|    - 'lax': Good balance (default)
|    - 'none': Only valid with secure=true; use for cross-origin embedding
|    Setting 'none' without HTTPS is a misconfiguration.
|
| 4. 'lifetime' => env('SESSION_LIFETIME', 120)
|    TRAINING: 120 minutes is a long session lifetime.
|    Production apps should use shorter lifetimes for sensitive operations
|    and implement absolute timeout (not just idle timeout).
|
| 5. Session driver
|    TRAINING: 'file' driver stores sessions as plain files on disk.
|    In production, prefer 'database' or 'redis' with proper access controls.
|    File sessions can be read by anyone with filesystem access.
|--------------------------------------------------------------------------
*/

return [
    'training_note' => 'See comments above for session security guidance.',
];
