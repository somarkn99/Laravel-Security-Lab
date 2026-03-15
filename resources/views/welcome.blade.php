@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto text-center">
        <h1 class="mt-5">Laravel Security Training Lab</h1>
        <div class="alert alert-danger mt-4">
            <h4>INTENTIONALLY INSECURE APPLICATION</h4>
            <p>This application contains deliberate security vulnerabilities for educational purposes.</p>
            <p><strong>DO NOT deploy this application to any public server.</strong></p>
        </div>
        <p class="lead">Use this lab to practice identifying, understanding, and fixing common Laravel security issues.</p>
        <div class="mt-4">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Start Training</a>
        </div>
        <div class="card mt-5 text-start">
            <div class="card-header"><strong>Training Credentials</strong></div>
            <div class="card-body">
                <table class="table">
                    <tr><th>Role</th><th>Email</th><th>Password</th></tr>
                    <tr><td><span class="badge bg-danger">Admin</span></td><td>admin@lab.test</td><td>admin123</td></tr>
                    <tr><td><span class="badge bg-secondary">User</span></td><td>alice@lab.test</td><td>password</td></tr>
                    <tr><td><span class="badge bg-secondary">User</span></td><td>bob@lab.test</td><td>password</td></tr>
                </table>
                <small class="text-muted">These are fake credentials for a local training environment only.</small>
            </div>
        </div>
    </div>
</div>
@endsection
