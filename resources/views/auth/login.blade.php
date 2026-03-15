@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <h2>Login</h2>

        <div class="training-note">
            <strong>Training Issues in this form:</strong>
            <ul>
                <li>No rate limiting on login attempts (brute force possible)</li>
                <li>Error messages reveal whether email exists (user enumeration)</li>
                <li>Session not properly invalidated on logout</li>
            </ul>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="/login">
                    {{-- GOOD PRACTICE: @csrf is present here --}}
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                            {{-- VULNERABILITY: Reveals whether email exists or password is wrong --}}
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
