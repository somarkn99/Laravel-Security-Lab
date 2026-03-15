<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * SECURITY TRAINING LAB - Product Model
 */
class Product extends Model
{
    use HasFactory;

    /**
     * VULNERABILITY: No $fillable or using permissive $fillable.
     * TRAINING: Without $fillable defined, all fields are unguarded.
     * Alternatively, you could set $guarded = [] which is equally dangerous.
     *
     * The fix: Explicitly list only the fields users should be able to set.
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'user_id',
        // TRAINING: If 'is_featured' or other privileged fields were here,
        // any user could set themselves as featured via mass assignment
    ];
}
