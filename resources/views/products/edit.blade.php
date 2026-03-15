@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<h2>Edit Product: {{ $product->name }}</h2>

<div class="training-note">
    <strong>Training Issues:</strong>
    <ul>
        <li>No ownership check - any user can edit any product</li>
        <li>No validation on the update endpoint</li>
    </ul>
</div>

<div class="col-md-6">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('products.update', $product->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $product->name }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $product->description }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="text" name="price" class="form-control" value="{{ $product->price }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="text" name="stock" class="form-control" value="{{ $product->stock }}">
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
