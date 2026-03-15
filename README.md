# Laravel Security Training Lab

## CRITICAL WARNING

```
THIS APPLICATION IS INTENTIONALLY INSECURE.
IT CONTAINS DELIBERATE SECURITY VULNERABILITIES FOR EDUCATIONAL PURPOSES ONLY.

DO NOT:
- Deploy this application to any public server
- Use real credentials, real data, or real API keys
- Connect it to any production database or service
- Expose it to any network beyond your local machine
- Use it as a template for real applications

THIS IS FOR LOCAL TRAINING USE ONLY.
```

## Overview

This lab contains intentional misconfigurations and vulnerabilities across 8 security topic areas in Laravel. Each issue is clearly labeled in code and documented below.

## Quick Start

```bash
# Clone / navigate to the project
cd laravel-security-lab

# Start the lab
docker-compose up -d

# The app will be available at http://localhost:8080
# phpMyAdmin at http://localhost:8081
```

## Training Credentials

| Role  | Email           | Password  |
|-------|-----------------|-----------|
| Admin | admin@lab.test  | admin123  |
| User  | alice@lab.test  | password  |
| User  | bob@lab.test    | password  |

---

## Vulnerability Scenarios

### 1. .env and Sensitive Configuration Exposure

**Where:** `.env`, `docker/apache/000-default.conf`, `app/Http/Controllers/DebugController.php`, `resources/views/debug/index.blade.php`

**What's broken:**
- Apache config does NOT block access to `.env`, `.git`, or other sensitive files
- `APP_KEY` is set to a predictable, weak value
- Fake API keys are present in `.env` showing patterns real developers follow — and forget to rotate
- `DebugController` exposes environment variables, DB config, and PHP internals via `/debug-info`

**Why it's dangerous:**
- If `.env` is accessible via browser, an attacker gets DB credentials, API keys, `APP_KEY`, and more
- A known `APP_KEY` lets an attacker forge signed cookies and decrypt encrypted payloads
- Debug info pages give reconnaissance data that helps attackers identify attack surface

**What to learn:**
- How to configure a web server to deny access to sensitive files
- Why `APP_KEY` must be random, secret, and rotated
- The difference between "this works in dev" and "this is safe in prod"

**Exercises:**
- [ ] Visit `http://localhost:8080/debug-info` — what sensitive data is exposed?
- [ ] Check `docker/apache/000-default.conf` — what's missing?
- [ ] Visit `http://localhost:8080/trigger-error` — what does APP_DEBUG=true reveal?
- [ ] Fix: Add `<Files ".env"> Require all denied </Files>` to Apache config
- [ ] Fix: Move `DebugController` behind auth middleware, or remove it entirely

---

### 2. Development vs Production Misconfiguration

**Where:** `.env` (`APP_DEBUG=true`), `app/Http/Controllers/DebugController.php`, `resources/views/debug/index.blade.php`

**What's broken:**
- `APP_DEBUG=true` is set in the environment
- A route `/trigger-error` deliberately throws an exception to demonstrate what debug mode reveals
- Verbose error output would expose stack traces, file paths, and env vars to any user

**Why it's dangerous:**
- Laravel's debug screen shows: full stack trace, request data, session data, environment variables
- An attacker can use this to map the application structure, find file paths, and discover credentials

**What to learn:**
- `APP_DEBUG` must be `false` in any production or staging environment
- Use proper logging (LOG_CHANNEL) to capture errors server-side without exposing them to users
- Create a custom `resources/views/errors/500.blade.php` for user-facing error pages

**Exercises:**
- [ ] Visit `/trigger-error` with `APP_DEBUG=true` — note what's revealed
- [ ] Change `APP_DEBUG=false` in `.env` and restart — compare the error screen
- [ ] Create a friendly `resources/views/errors/500.blade.php` page
- [ ] Find where error reporting should be configured differently between environments

---

### 3. APP_KEY Importance

**Where:** `.env`, `app/Models/User.php` (comments), `app/Http/Controllers/Auth/LoginController.php`

**What's broken:**
- `APP_KEY` is set to a predictable, all-zero base64 value
- No guidance in the project about key rotation
- The key is "committed" to version control in the training `.env`

**Why it's dangerous:**
- `APP_KEY` is used to sign and encrypt session cookies, CSRF tokens, and `Illuminate\Encryption\Encrypter`
- If an attacker knows your `APP_KEY`, they can:
  - Forge valid session cookies and impersonate any user
  - Decrypt any data encrypted with `encrypt()`
  - Potentially achieve remote code execution in some configurations via crafted serialized payloads

**What to learn:**
- `APP_KEY` must be generated with `php artisan key:generate` and never hardcoded
- Never commit `.env` to version control (add it to `.gitignore`)
- Key rotation should be part of your security incident response process

**Exercises:**
- [ ] Inspect the current `APP_KEY` in `.env` — why is it weak?
- [ ] Run `php artisan key:generate` inside the container and observe the change
- [ ] Verify `.env` is in `.gitignore`
- [ ] Research: what is `base64:` prefix in `APP_KEY` for?

---

### 4. CSRF Protection

**Where:** `routes/web.php`, `app/Http/Controllers/ProductController.php`, `resources/views/products/index.blade.php`

**What's broken:**
- Route `GET /products/{id}/delete-unsafe` performs a destructive action via GET request
- GET requests don't carry or require a CSRF token
- The safe `DELETE` form uses `@csrf` and `@method('DELETE')` — compare them

**Why it's dangerous:**
- A malicious page can embed `<img src="http://localhost:8080/products/5/delete-unsafe">` or use JavaScript `fetch()`
- When a logged-in user visits the malicious page, their browser silently sends the GET request
- The server processes it because there's no CSRF token to verify

**What to learn:**
- State-changing operations (create, update, delete) must use POST/PUT/DELETE, never GET
- Laravel's `@csrf` directive adds a hidden token field that Laravel verifies on every POST/PUT/DELETE
- The `VerifyCsrfToken` middleware handles this automatically for all non-GET routes

**Exercises:**
- [ ] Find the `destroyUnsafe` method in `ProductController.php`
- [ ] Look at both Delete buttons in `products/index.blade.php` — what's the difference?
- [ ] Try accessing the unsafe delete URL directly in your browser
- [ ] Fix: Remove the GET delete route and use only the DELETE form with `@csrf`

---

### 5. Middleware and Authorization Mistakes

**Where:** `routes/web.php`, `app/Http/Controllers/AdminController.php`, `app/Http/Middleware/AdminMiddleware.php`

**What's broken:**
- Route `GET /admin/users-unprotected` is outside the auth middleware group — no login required
- Admin controller methods contain inline role checks instead of using `AdminMiddleware`
- `AdminMiddleware` exists but is not applied to the admin route group
- `AdminController::settings()` uses `is_admin` check while others use `role === 'admin'` — inconsistency
- `AdminController::promoteUser()` has NO authorization check — any logged-in user can call it

**Why it's dangerous:**
- Inline checks are error-prone: a new route in the admin prefix won't have protection unless the developer remembers to add the check
- Inconsistent authorization logic creates gaps
- Missing authorization on privilege-escalation endpoints is a critical vulnerability

**What to learn:**
- Centralize authorization logic in middleware, not scattered across controllers
- Apply middleware at the route group level, not per-controller-method
- Test every route by logging in as each role and verifying access

**Exercises:**
- [ ] Visit `/admin/users-unprotected` while logged out (use incognito)
- [ ] While logged in as `alice@lab.test` (regular user), try `POST /admin/users/1/promote`
- [ ] Find `AdminMiddleware.php` — it's correct but not applied. Fix the route group.
- [ ] Fix: Move the admin route group inside `Route::middleware(['auth', 'admin'])`
- [ ] Fix: Register `AdminMiddleware` in `bootstrap/app.php` as `'admin'`

---

### 6. Session and Cookie Security

**Where:** `.env`, `config/session.php` (standard file), `config/session_training_notes.php`

**What's broken (conceptually in this training environment):**
- No HTTPS → `SESSION_SECURE_COOKIE` cannot be true (cookies sent in plaintext)
- Session driver is `file` (insecure in multi-server environments)
- Session lifetime is 120 minutes with no absolute timeout
- The `same_site` setting defaults to `lax` — acceptable, but `strict` would be better for sensitive apps

**Why it's dangerous:**
- Without `secure` cookies, session tokens can be intercepted over HTTP (man-in-the-middle)
- Without `http_only`, JavaScript could access and steal session cookies (XSS session hijacking)
- Long session lifetimes give attackers more time to use stolen tokens

**What to learn:**
- In production: `SESSION_SECURE_COOKIE=true` (requires HTTPS)
- Keep `http_only=true` (Laravel default — don't change it)
- Use `same_site=lax` or `strict`
- Use shorter session lifetimes for sensitive operations
- Prefer `database` or `redis` session drivers in production

**Exercises:**
- [ ] Open `config/session.php` — find the `secure`, `http_only`, and `same_site` settings
- [ ] Read `config/session_training_notes.php` for detailed explanations
- [ ] Research: what is the difference between `same_site=lax` and `same_site=strict`?
- [ ] Fix: Describe what changes you'd make to `config/session.php` for production

---

### 7. Validation Problems

**Where:** `app/Http/Controllers/ProfileController.php`, `app/Http/Controllers/ContactController.php`, `app/Http/Controllers/ProductController.php`, `app/Http/Requests/StoreProductRequest.php`

**What's broken:**
- `ProfileController::update()` — no validation, MD5 password hashing
- `ContactController::store()` — no validation, raw SQL with string interpolation
- `ProductController::store()` — no validation, accepts any input via `$request->all()`
- Compare with `ProductController::storeSafe()` which uses `StoreProductRequest`

**Why it's dangerous:**
- Missing validation allows empty/malformed data into the database
- Missing validation on numeric fields allows negative prices, huge stock numbers
- Missing validation enables SQL injection when combined with raw queries
- MD5 is cryptographically broken for passwords — use `Hash::make()` (bcrypt/argon2)

**What to learn:**
- Always validate user input at the controller level using `$request->validate()` or FormRequests
- Use `$request->validated()` (not `$request->all()`) after validation to get only safe fields
- Always use `Hash::make()` and `Hash::check()` for passwords — never MD5/SHA1
- FormRequest classes keep validation DRY and testable

**Exercises:**
- [ ] Submit the insecure product form with `price=-999` and `name=` (empty) — what happens?
- [ ] Submit the secure product form with the same inputs — compare the behavior
- [ ] Open `StoreProductRequest.php` and `ProductController::store()` side by side
- [ ] Fix `ProfileController::update()`: add validation, replace MD5 with `Hash::make()`
- [ ] Fix `ContactController::store()`: use parameterized queries or Eloquent

---

### 8. "Laravel Protects You, But Not Instead of You"

**Where:** Throughout the entire application

**Examples of where Laravel DOES protect you (correctly used):**
- `@csrf` in Blade forms → automatic CSRF token validation
- `{{ $variable }}` in Blade → automatic HTML escaping (prevents XSS)
- Eloquent ORM → parameterized queries by default (prevents SQL injection)
- `Hash::make()` → proper bcrypt hashing (when used)
- `auth` middleware → session-based authentication (when applied)

**Examples of where the app BYPASSES Laravel's protections:**
- Raw `DB::statement("... {$variable} ...")` → SQL injection despite Laravel's ORM being available
- `{!! $variable !!}` → bypasses Blade's XSS escaping (shown in contact view comments)
- GET route for delete → bypasses CSRF protection that POST routes would have
- Inline controller checks instead of middleware → inconsistent protection
- MD5 hashing instead of `Hash::make()` → bypasses Laravel's secure password hashing

**What to learn:**
- A framework provides security tools — developers must use them correctly
- The most common mistake is bypassing the framework's built-in protections
- Review every place you use raw SQL, `{!! !!}`, or skip middleware

**Exercises:**
- [ ] Find every `DB::statement` / `DB::select` with string interpolation in the codebase
- [ ] Find every `{!! !!}` in Blade views and assess if it's safe
- [ ] Check every route and verify appropriate middleware is applied
- [ ] Identify all places where Laravel's protections are being bypassed

---

## Training Exercise Checklist

### Identify the Bug
- [ ] Find the unprotected admin endpoint accessible without login
- [ ] Find the SQL injection vulnerability in the contact form
- [ ] Find the state-changing GET route (CSRF bypass)
- [ ] Find the missing authorization on the user promotion endpoint
- [ ] Find the weak password hashing algorithm
- [ ] Find the mass assignment vulnerability in the User model
- [ ] Find the debug information disclosure endpoint
- [ ] Find where APP_DEBUG=true causes verbose error output

### Explain the Impact
- [ ] For each vulnerability: write 2-3 sentences describing how an attacker could exploit it
- [ ] For each vulnerability: describe what data or functionality is at risk
- [ ] For each vulnerability: rate the severity (Low/Medium/High/Critical) and explain why

### Fix It
- [ ] Apply `AdminMiddleware` to all admin routes
- [ ] Remove the unprotected admin users route
- [ ] Replace raw SQL in ContactController with Eloquent
- [ ] Add authorization check to `promoteUser()`
- [ ] Add validation to `ProfileController::update()`
- [ ] Replace MD5 with `Hash::make()` in ProfileController
- [ ] Remove the unsafe GET delete route
- [ ] Remove or protect the DebugController routes
- [ ] Fix the Apache config to deny access to `.env`
- [ ] Remove `role` and `is_admin` from User `$fillable`
- [ ] Standardize role checks across the application
- [ ] Set `APP_DEBUG=false`

### Verify the Fix
- [ ] After fixing the admin middleware: verify non-admin users get 403
- [ ] After fixing the unprotected route: verify it redirects to login
- [ ] After fixing SQL injection: verify the parameterized query works
- [ ] After fixing authorization: verify regular users cannot promote themselves
- [ ] After fixing validation: verify invalid product data is rejected
- [ ] After fixing password hashing: verify login still works with new hash
- [ ] After fixing CSRF: verify all delete operations require a form submission

---

## Trainer Mode

### Learning Objectives
By the end of this lab, students should be able to:
1. Identify common security misconfigurations in Laravel applications
2. Explain the impact of each vulnerability in business and technical terms
3. Apply Laravel's built-in security tools correctly
4. Understand the difference between framework protection and developer responsibility

### Suggested Order for Reviewing Issues

1. **Start with APP_DEBUG** — most visually impactful; immediately shows what debug mode exposes
2. **Move to the unprotected admin route** — dramatic: access admin data without logging in
3. **Cover CSRF** — show both the GET delete and the proper DELETE form side by side
4. **Cover validation** — use the product create form to show rejected vs accepted input
5. **Cover middleware/authorization** — trace the admin middleware that exists but isn't applied
6. **Cover session/cookie security** — review config/session.php settings together
7. **Cover SQL injection** — look at the contact form raw SQL query
8. **Cover mass assignment** — show the User model $fillable and how role escalation works
9. **Conclude with the APP_KEY topic** — explain encryption implications

### Instructor Notes

**APP_DEBUG:**
- Have students visit `/trigger-error` before and after changing `APP_DEBUG`
- Ask: "What would an attacker do with this information?"
- Discuss: Logging vs. displaying errors

**Unprotected Route:**
- Have students open the URL in incognito while another student is logged in
- Emphasize: "The bug is in the routing file, not in the controller logic"
- Discuss: Defense in depth — multiple layers of protection

**CSRF:**
- Show the two delete buttons in the products list
- Explain: "A GET request means any website in the world can trigger this action"
- Demo concept: `<img src="http://localhost:8080/products/1/delete-unsafe">`

**Middleware Gaps:**
- Walk through `AdminMiddleware.php` — it's correct!
- Walk through `routes/web.php` — it's not applied!
- Ask: "What's the difference between having the right tool and using it right?"

**Session Security:**
- Walk through `config/session.php` line by line
- Draw the difference: secure cookies (HTTPS) vs. http_only (JS access) vs. same_site (CSRF)
- Ask: "What are the three different ways a session token can be stolen?"

**SQL Injection:**
- Show the raw query string in ContactController
- Ask students to try `'; DROP TABLE contacts; --` as the message field
- Compare with the parameterized alternative

**Mass Assignment:**
- Show the User model `$fillable`
- Ask: "What happens if you add `role=admin` to the profile update POST body?"
- Demo using browser developer tools

### Discussion Questions

1. Why is it more dangerous to have `APP_DEBUG=true` on a production server than just "showing error details"?
2. If the `AdminMiddleware` is correctly written but not applied, who is responsible — the framework or the developer?
3. Why is GET-based deletion more dangerous than just "forgetting CSRF"?
4. If a developer says "we validate on the frontend, so backend validation is redundant", how would you respond?
5. Why is inconsistency in authorization checks (using `is_admin` in one place and `role` in another) a security problem, not just a code quality problem?
6. What is the relationship between APP_KEY and session security? Why does a leaked APP_KEY affect more than just encryption?
7. If `http_only` prevents JavaScript from reading cookies, and `same_site=lax` prevents cross-site requests, why do we still need CSRF tokens?

---

## File Structure

```
laravel-security-lab/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/LoginController.php         # Auth: user enumeration, no rate limiting
│   │   │   ├── AdminController.php              # Auth: inline checks, missing middleware
│   │   │   ├── ContactController.php            # SQL injection, no validation
│   │   │   ├── DashboardController.php          # Relatively safe (comparison)
│   │   │   ├── DebugController.php              # Debug info exposure
│   │   │   ├── ProductController.php            # CSRF, no validation, no ownership
│   │   │   └── ProfileController.php            # No validation, MD5 passwords
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php              # Correct but not applied
│   │   └── Requests/
│   │       └── StoreProductRequest.php          # GOOD: proper FormRequest
│   └── Models/
│       ├── User.php                             # Mass assignment: role in $fillable
│       └── Product.php
├── config/
│   └── session_training_notes.php              # Session security annotations
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/DatabaseSeeder.php
├── docker/
│   ├── apache/000-default.conf                 # Missing .env protection
│   └── entrypoint.sh
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── auth/login.blade.php
│   ├── admin/                                   # Admin panel views
│   ├── contact/index.blade.php                  # Contact form (SQL injection)
│   ├── dashboard/index.blade.php
│   ├── debug/index.blade.php                    # Debug info exposure
│   ├── products/                                # Products CRUD views
│   ├── profile/edit.blade.php
│   └── welcome.blade.php
├── routes/
│   └── web.php                                  # Routing vulnerabilities
├── .env                                         # Insecure config (training only)
├── .env.example
├── composer.json
├── docker-compose.yml
├── Dockerfile
└── README.md
```
