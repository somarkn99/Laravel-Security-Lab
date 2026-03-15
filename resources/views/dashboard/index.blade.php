@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2>Dashboard</h2>
<p>Welcome, <strong>{{ $user->name }}</strong>!</p>
<p>Role: <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-secondary' }}">{{ $user->role }}</span></p>

<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3>{{ $productCount }}</h3>
                <p>Total Products</p>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">Training Lab Navigation</div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5>Vulnerability Areas</h5>
                <ul>
                    <li><a href="{{ route('debug.info') }}">Debug Info Page</a> <span class="vulnerability-badge">VULN</span></li>
                    <li><a href="{{ route('admin.users.unprotected') }}">Unprotected Admin Users</a> <span class="vulnerability-badge">VULN</span></li>
                    <li><a href="{{ route('contact.index') }}">Contact Form (SQL Injection)</a> <span class="vulnerability-badge">VULN</span></li>
                    <li><a href="{{ route('profile.edit') }}">Profile Edit (No Validation)</a> <span class="vulnerability-badge">VULN</span></li>
                    <li><a href="{{ route('products.create') }}">Products Create (Unsafe)</a> <span class="vulnerability-badge">VULN</span></li>
                </ul>
            </div>
            <div class="col-md-6">
                <h5>Comparison: Secure Areas</h5>
                <ul>
                    <li><a href="{{ route('products.index') }}">Products (has safe version)</a> <span class="secure-badge">COMPARE</span></li>
                    <li><a href="{{ route('admin.index') }}">Admin Panel (with auth)</a> <span class="secure-badge">COMPARE</span></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
