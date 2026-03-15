@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <h2>Products</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
</div>

<div class="training-note">
    <strong>Training Issues:</strong>
    <ul>
        <li>Any logged-in user can edit or delete any product (no ownership check)</li>
        <li>The "Delete (Unsafe)" button uses a GET request - no CSRF protection</li>
        <li>The "Delete (Safe)" button uses a DELETE form with CSRF token - compare them</li>
    </ul>
</div>

<table class="table mt-3">
    <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>${{ number_format($product->price, 2) }}</td>
            <td>{{ $product->stock }}</td>
            <td>
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-secondary">Edit</a>

                {{-- VULNERABILITY: GET-based delete - no CSRF protection --}}
                <a href="{{ route('products.destroy.unsafe', $product->id) }}"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Delete via unsafe GET?')">
                    Delete (Unsafe) <span class="vulnerability-badge">VULN</span>
                </a>

                {{-- GOOD PRACTICE: DELETE form with CSRF token --}}
                <form method="POST" action="{{ route('products.destroy', $product->id) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete with CSRF?')">
                        Delete (Safe) <span class="secure-badge">CSRF OK</span>
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5">No products found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
