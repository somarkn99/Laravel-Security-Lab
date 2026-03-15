@extends('layouts.app')

@section('title', 'Admin - Users')

@section('content')
<h2>User Management</h2>

<div class="training-note">
    <strong>Training Issue:</strong> The "Promote to Admin" button below calls
    <code>POST /admin/users/{id}/promote</code> which has NO authorization check.
    Any logged-in user (not just admins) can call this endpoint directly.
    Try it while logged in as alice@lab.test!
</div>

<table class="table">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
            <td>
                @if($user->role !== 'admin')
                <form method="POST" action="{{ route('admin.users.promote', $user->id) }}" class="d-inline">
                    @csrf
                    {{-- VULNERABILITY: This form action works for ANY logged-in user --}}
                    <button type="submit" class="btn btn-sm btn-warning">Promote to Admin</button>
                </form>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
