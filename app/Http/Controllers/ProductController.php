<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * SECURITY TRAINING LAB - ProductController
 *
 * Demonstrates BOTH vulnerable and secure patterns side by side.
 * INTENTIONAL vulnerabilities: missing validation, missing CSRF, unsafe deletion.
 * SECURE examples: FormRequest validation, proper DELETE with CSRF.
 */
class ProductController extends Controller
{
    /**
     * List products.
     * TRAINING NOTE: Using Eloquent here is fine - no raw SQL issues.
     */
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store product - INSECURE version (no validation).
     *
     * VULNERABILITY 1: No input validation.
     * TRAINING: Price could be negative, name could be empty or contain scripts,
     * description could be 100MB of text.
     *
     * VULNERABILITY 2: Uses $request->all() with create() - potential mass assignment.
     * TRAINING: If Product model has no $fillable defined, this could set any column.
     */
    public function store(Request $request)
    {
        // INTENTIONALLY INSECURE FOR TRAINING: No validation, no fillable guard
        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Product created (no validation).');
    }

    /**
     * Store product - SECURE version using FormRequest.
     *
     * GOOD PRACTICE: Uses StoreProductRequest which has validation rules.
     * TRAINING: Compare this method with store() above to see the difference.
     */
    public function storeSafe(StoreProductRequest $request)
    {
        // GOOD: FormRequest has already validated the data before this runs
        Product::create($request->validated());

        return redirect()->route('products.index')->with('success', 'Product created safely with validation.');
    }

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        // VULNERABILITY: No ownership/authorization check
        // TRAINING: Any authenticated user can edit ANY product, not just their own.
        // Should check: if ($product->user_id !== Auth::id()) { abort(403); }

        return view('products.edit', compact('product'));
    }

    /**
     * Update product.
     *
     * VULNERABILITY: No authorization - any user can update any product.
     * VULNERABILITY: No validation on update either.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // VULNERABILITY: No auth check - any logged-in user can update any product
        // VULNERABILITY: No input validation
        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    /**
     * Delete product - SAFE version (POST/DELETE with CSRF).
     *
     * GOOD PRACTICE: Uses DELETE method with CSRF token (see Blade form).
     * TRAINING: This is the correct way to delete resources.
     */
    public function destroy($id)
    {
        // VULNERABILITY: Still no ownership check - any user can delete any product
        // But at least CSRF is enforced here via the DELETE form
        Product::findOrFail($id)->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted (safe method).');
    }

    /**
     * Delete product - UNSAFE version via GET (no CSRF).
     *
     * VULNERABILITY: State-changing operation via GET request.
     * TRAINING: GET requests should be idempotent and read-only.
     * An attacker could embed <img src="/products/5/delete-unsafe"> on any page
     * and any logged-in user who views it will delete product #5.
     * This is a classic CSRF attack vector.
     */
    public function destroyUnsafe($id)
    {
        // INTENTIONALLY INSECURE FOR TRAINING: No CSRF protection on a destructive action
        Product::findOrFail($id)->delete();

        return redirect()->route('products.index')
            ->with('warning', 'Product deleted via unsafe GET method (no CSRF protection)!');
    }
}
