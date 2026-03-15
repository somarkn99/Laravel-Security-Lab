@extends('layouts.app')

@section('title', 'Users (UNPROTECTED)')

@section('content')
<div class="alert alert-danger">
    <h4>VULNERABILITY DEMONSTRATION</h4>
    <p>You are viewing this page WITHOUT being logged in (try opening in incognito).</p>
    <p>This route <code>/admin/users-unprotected</code> is outside the auth middleware group.</p>
    <p>Anyone on the internet could see this user list if this were deployed publicly.</p>
</div>

<h2>All Users (No Auth Required) <span class="vulnerability-badge">VULN</span></h2>

<table class="table">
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
