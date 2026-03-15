<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * SECURITY TRAINING LAB - User Model
 *
 * Contains intentional misconfiguration for training purposes.
 * VULNERABILITY: Fillable includes 'role' and 'is_admin' which enables mass assignment attacks.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * VULNERABILITY: Mass Assignment Risk
     *
     * TRAINING: Including 'role' and 'is_admin' in $fillable means that
     * anywhere you call User::create($request->all()) or $user->fill($request->all()),
     * an attacker can send role=admin or is_admin=1 in the request body.
     *
     * The fix: Remove 'role' and 'is_admin' from $fillable, or use $guarded.
     * Never expose role/permission fields to user-controlled input.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',       // INTENTIONALLY INSECURE FOR TRAINING: Should NOT be fillable
        'is_admin',   // INTENTIONALLY INSECURE FOR TRAINING: Should NOT be fillable
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // TRAINING NOTE: Password is stored as-is (MD5 via ProfileController)
            // In a secure app, you'd use: 'password' => 'hashed',
            // and always use Hash::make() for passwords
        ];
    }

    /**
     * Check if user is admin.
     * TRAINING: Two different ways to check admin status exist in this app.
     * Inconsistency leads to security gaps.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
