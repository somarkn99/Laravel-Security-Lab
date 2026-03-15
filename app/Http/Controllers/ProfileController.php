<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * SECURITY TRAINING LAB - ProfileController
 *
 * Contains INTENTIONAL vulnerabilities for training:
 * - Missing input validation
 * - Mass assignment risk
 * - Insecure password handling
 */
class ProfileController extends Controller
{
    /**
     * Show profile edit form.
     */
    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    /**
     * Update profile.
     *
     * VULNERABILITY 1: No input validation at all.
     * TRAINING: Name could be anything (empty string, XSS payload, 10000 chars).
     * Should use $request->validate([...]) or a FormRequest.
     *
     * VULNERABILITY 2: Mass assignment via fill() with all input.
     * TRAINING: $user->fill($request->all()) is dangerous if the User model's
     * $guarded or $fillable is not properly configured. An attacker could send
     * extra fields like 'role' => 'admin' or 'is_admin' => 1.
     *
     * VULNERABILITY 3: Password stored with a weak hash (MD5).
     * TRAINING: NEVER use MD5 for passwords. Laravel's Hash::make() uses bcrypt by default.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // VULNERABILITY: No validation
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        // VULNERABILITY: MD5 for password hashing - intentionally insecure for training
        if ($request->filled('password')) {
            // INTENTIONALLY INSECURE FOR TRAINING - DO NOT USE MD5 FOR PASSWORDS
            $user->password = md5($request->input('password'));
        }

        // VULNERABILITY: Mass assignment - an attacker could add role=admin to the POST body
        // and this would update it if 'role' is in $fillable
        // Uncomment below to make it worse:
        // $user->fill($request->all());

        $user->save();

        return back()->with('success', 'Profile updated.');
    }
}
