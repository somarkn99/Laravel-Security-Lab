<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--
        TRAINING NOTE: Missing security-related meta tags:
        - Content-Security-Policy
        - X-Frame-Options (should be in HTTP header anyway)
    -->
    <title>Laravel Security Lab - @yield('title', 'Home')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .vulnerability-badge { background: #dc3545; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.75em; }
        .training-note { background: #fff3cd; border-left: 4px solid #ffc107; padding: 10px 15px; margin: 10px 0; font-size: 0.9em; }
        .secure-badge { background: #28a745; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.75em; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <span class="vulnerability-badge">TRAINING LAB</span> Security Lab
            </a>
            <div class="navbar-nav ms-auto">
                @auth
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('products.index') }}">Products</a>
                    <a class="nav-link" href="{{ route('contact.index') }}">Contact</a>
                    <a class="nav-link" href="{{ route('profile.edit') }}">Profile</a>
                    @if(auth()->user()->role === 'admin')
                        <a class="nav-link text-warning" href="{{ route('admin.index') }}">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-light">Logout</button>
                    </form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Training lab warning banner -->
        <div class="alert alert-danger border-2 mb-4" role="alert">
            <strong>WARNING:</strong> This is an intentionally insecure training application.
            It must NEVER be deployed to production or exposed to the public internet.
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
