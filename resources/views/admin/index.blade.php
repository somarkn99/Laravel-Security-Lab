@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')
<h2>Admin Panel</h2>

<div class="training-note">
    <strong>Training Issues here:</strong>
    <ul>
        <li>Role check is done <em>inside the controller method</em> (fragile - easy to forget on new routes)</li>
        <li>The AdminMiddleware exists but is NOT applied to these routes</li>
        <li>Route /admin/settings uses a <em>different</em> check (is_admin vs role)</li>
        <li>Route /admin/users/{id}/promote has NO authorization check at all</li>
    </ul>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h3>{{ $userCount }}</h3>
                <p>Total Users</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('admin.users') }}" class="btn btn-primary">Manage Users</a>
    <a href="{{ route('admin.settings') }}" class="btn btn-secondary">Settings</a>
    <a href="{{ route('admin.users.unprotected') }}" class="btn btn-danger">
        Unprotected Users Route <span class="vulnerability-badge">VULN</span>
    </a>
</div>

<table class="table mt-4">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr></thead>
    <tbody>
    @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
