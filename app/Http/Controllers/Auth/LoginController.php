<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * SECURITY TRAINING LAB - LoginController
 *
 * This controller contains intentional security issues for training.
 * Study the comments to identify each problem.
 */
class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login attempt.
     *
     * VULNERABILITY: No rate limiting on login attempts.
     * TRAINING: This allows unlimited brute force attempts.
     * Laravel provides throttle middleware: Route::middleware(['throttle:5,1'])
     * Or use the built-in RateLimiter in App\Providers\RouteServiceProvider.
     *
     * VULNERABILITY: Verbose error messages.
     * TRAINING: "Invalid email" vs "Invalid password" reveals whether
     * the email exists in the system (user enumeration).
     */
    public function login(Request $request)
    {
        // VULNERABILITY: No validation - accepts any input format
        // Should use: $request->validate(['email' => 'required|email', 'password' => 'required'])
        $email = $request->input('email');
        $password = $request->input('password');

        if (Auth::attempt(['email' => $email, 'password' => $password])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        // VULNERABILITY: User enumeration - check if email exists separately
        // A secure implementation returns a generic "These credentials do not match our records."
        $emailExists = \App\Models\User::where('email', $email)->exists();

        if (!$emailExists) {
            return back()->withErrors([
                'email' => 'No account found with that email address.', // Reveals email doesn't exist
            ]);
        }

        return back()->withErrors([
            'password' => 'The password is incorrect.', // Reveals email exists, only password is wrong
        ]);
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // VULNERABILITY: Not invalidating and regenerating session token after logout
        // Should call: $request->session()->invalidate(); $request->session()->regenerateToken();
        // Without this, the old session token might still be valid (session fixation risk)

        return redirect('/login');
    }
}
