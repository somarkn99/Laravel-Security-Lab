@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<h2>Edit Profile</h2>

<div class="training-note">
    <strong>Training Issues in this form:</strong>
    <ul>
        <li>No server-side input validation (any value accepted)</li>
        <li>Password hashed with MD5 if changed (insecure)</li>
        <li>Mass assignment risk if attacker adds extra fields to POST body</li>
        <li>Try adding <code>role=admin</code> to the POST body via browser devtools</li>
    </ul>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Profile (Insecure) <span class="vulnerability-badge">VULN</span></div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                        {{-- No validation - any value accepted --}}
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password (leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control">
                        <small class="text-danger">Warning: This form uses MD5 hashing (intentionally insecure)</small>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
