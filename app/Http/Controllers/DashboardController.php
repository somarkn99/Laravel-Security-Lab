<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * SECURITY TRAINING LAB - DashboardController
 * Relatively safe - demonstrates correct patterns for comparison.
 */
class DashboardController extends Controller
{
    /**
     * Show dashboard - this one is correctly protected by auth middleware in routes.
     */
    public function index()
    {
        $user = Auth::user();
        $productCount = Product::count();

        // GOOD PRACTICE: Using Eloquent relationships instead of raw queries
        return view('dashboard.index', compact('user', 'productCount'));
    }
}
