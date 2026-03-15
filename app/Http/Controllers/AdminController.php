<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * SECURITY TRAINING LAB - AdminController
 *
 * Contains INTENTIONAL security misconfigurations for training.
 * Issues: missing middleware protection, weak role checks, raw SQL queries.
 */
class AdminController extends Controller
{
    /**
     * Admin dashboard index.
     *
     * VULNERABILITY: Role check is done here in the controller instead of middleware.
     * TRAINING: This is fragile - if a new route is added to admin prefix,
     * the developer might forget to add the check. Use middleware instead.
     */
    public function index()
    {
        // Inline role check - bad pattern
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Access denied.');
        }

        $userCount = User::count();
        $users = User::all();

        return view('admin.index', compact('userCount', 'users'));
    }

    /**
     * List all users.
     *
     * VULNERABILITY: Same fragile inline role check.
     * VULNERABILITY: Raw SQL query - potential for injection if input were included.
     * TRAINING: This demonstrates why you should prefer Eloquent over raw queries.
     */
    public function users()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        // INTENTIONALLY INSECURE FOR TRAINING: Using raw DB query unnecessarily
        // The safe equivalent: User::all()
        $users = DB::select('SELECT * FROM users');

        return view('admin.users', compact('users'));
    }

    /**
     * Users list - UNPROTECTED version (no auth middleware on the route).
     *
     * VULNERABILITY: This endpoint has NO authentication or authorization check.
     * TRAINING: The route /admin/users-unprotected is outside the auth middleware group.
     * Any visitor can see the full user list.
     */
    public function usersUnprotected()
    {
        // INTENTIONALLY INSECURE FOR TRAINING: No auth or role check whatsoever
        $users = User::all();

        return view('admin.users_unprotected', compact('users'));
    }

    /**
     * Admin settings page.
     *
     * VULNERABILITY: Weak role check - checks 'is_admin' column directly
     * instead of using a consistent role system. Different checks in different
     * places lead to confusion and security gaps.
     */
    public function settings()
    {
        // VULNERABILITY: Inconsistent role checking - using different column than elsewhere
        // Other methods check Auth::user()->role === 'admin'
        // This one checks Auth::user()->is_admin
        // If the is_admin flag is not set, this check passes even for non-admins!
        if (!Auth::user()->is_admin) {
            abort(403);
        }

        $config = [
            'app_name' => config('app.name'),
            'app_env' => config('app.env'),
            // VULNERABILITY: Exposing sensitive config to the view
            'app_key_preview' => substr(config('app.key'), 0, 20) . '...',
            'db_host' => config('database.connections.mysql.host'),
            'db_database' => config('database.connections.mysql.database'),
        ];

        return view('admin.settings', compact('config'));
    }

    /**
     * Promote a user to admin.
     *
     * VULNERABILITY: No authorization check - ANY logged-in user can promote others.
     * TRAINING: This endpoint is inside the auth middleware group but has no admin check.
     * A regular user could make themselves admin by calling POST /admin/users/{id}/promote
     */
    public function promoteUser(Request $request, $id)
    {
        // INTENTIONALLY INSECURE FOR TRAINING: No admin check here
        $user = User::findOrFail($id);
        $user->role = 'admin';
        $user->is_admin = true;
        $user->save();

        return redirect()->route('admin.users')->with('success', "User {$user->name} promoted to admin.");
    }
}
