<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * SECURITY TRAINING LAB - ContactController
 *
 * Contains INTENTIONAL vulnerabilities for training:
 * - Missing validation
 * - Potential XSS via unescaped output (see Blade view)
 * - Raw SQL with user input (SQL injection risk)
 */
class ContactController extends Controller
{
    /**
     * Show contact form.
     */
    public function index()
    {
        return view('contact.index');
    }

    /**
     * Store contact message.
     *
     * VULNERABILITY 1: No input validation.
     * TRAINING: Name, email, message could be empty, malformed, or malicious.
     *
     * VULNERABILITY 2: Raw SQL query with direct string interpolation.
     * TRAINING: This is a classic SQL injection vulnerability.
     * The safe alternative is to use parameterized queries or Eloquent.
     *
     * VULNERABILITY 3: Storing raw user input and displaying it unescaped.
     * TRAINING: If the view uses {!! !!} instead of {{ }}, this becomes stored XSS.
     */
    public function store(Request $request)
    {
        // VULNERABILITY: No validation - all inputs accepted as-is
        $name = $request->input('name');
        $email = $request->input('email');
        $message = $request->input('message');

        // INTENTIONALLY INSECURE FOR TRAINING: SQL injection vulnerability
        // An attacker could input: '; DROP TABLE contacts; --
        // The safe version uses parameterized query:
        // DB::insert('INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)', [$name, $email, $message]);
        // Or even better, use Eloquent: Contact::create([...])
        DB::statement("INSERT INTO contacts (name, email, message, created_at, updated_at)
            VALUES ('{$name}', '{$email}', '{$message}', NOW(), NOW())");

        return back()->with('success', 'Message sent! (Insecure version)');
    }
}
