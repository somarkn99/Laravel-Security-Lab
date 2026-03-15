<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebugController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SECURITY TRAINING LAB - Web Routes
|--------------------------------------------------------------------------
| This file contains INTENTIONALLY INSECURE route configurations.
| Study and identify the security issues in each section.
|--------------------------------------------------------------------------
*/

// ============================================================
// PUBLIC ROUTES
// ============================================================

Route::get('/', function () {
    return view('welcome');
});

// --- Auth ---
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ============================================================
// VULNERABILITY: DEBUG/ERROR ROUTE - No auth protection
// TRAINING: This route intentionally exposes verbose debug info
// It should require authentication or not exist in production
// ============================================================
Route::get('/debug-info', [DebugController::class, 'index'])->name('debug.info');
Route::get('/trigger-error', [DebugController::class, 'triggerError'])->name('debug.error');

// ============================================================
// VULNERABILITY: MISSING AUTH MIDDLEWARE
// TRAINING: This admin route has NO middleware protection.
// Any unauthenticated user can access it.
// Compare with the protected version below.
// ============================================================
Route::get('/admin/users-unprotected', [AdminController::class, 'usersUnprotected'])
    ->name('admin.users.unprotected');

// ============================================================
// AUTHENTICATED ROUTES - with middleware
// ============================================================
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ============================================================
    // VULNERABILITY: MISSING CSRF - State-changing GET route
    // TRAINING: This route deletes a product using GET (no CSRF token required).
    // Compare with the proper DELETE form below.
    // ============================================================
    Route::get('/products/{id}/delete-unsafe', [ProductController::class, 'destroyUnsafe'])
        ->name('products.destroy.unsafe');

    // Products CRUD (mixed security - some endpoints are properly protected, some are not)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

    // VULNERABILITY: No validation on this store route (see ProductController)
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');

    // Proper product route with real validation via FormRequest
    Route::post('/products/store-safe', [ProductController::class, 'storeSafe'])->name('products.store.safe');

    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');

    // Proper DELETE with CSRF
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    // VULNERABILITY: Missing validation on profile update (see ProfileController)
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Contact
    Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');

    // VULNERABILITY: Missing validation + no CSRF awareness check in controller
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

    // ============================================================
    // ADMIN ROUTES - VULNERABILITY: Only checks role in controller, not middleware
    // TRAINING: Admin check is done inside the controller method, not enforced
    // at the routing level. This is an inconsistent protection pattern.
    // ============================================================
    Route::prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');

        // VULNERABILITY: This route should be admin-only but uses a weak check
        Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');

        // VULNERABILITY: No authorization at all - any logged-in user can promote others
        Route::post('/users/{id}/promote', [AdminController::class, 'promoteUser'])
            ->name('admin.users.promote');
    });
});
