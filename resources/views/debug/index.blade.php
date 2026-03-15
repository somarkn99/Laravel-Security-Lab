@extends('layouts.app')

@section('title', 'Debug Info')

@section('content')
<h2>Debug Information <span class="vulnerability-badge">CRITICAL VULNERABILITY</span></h2>

<div class="alert alert-danger">
    <strong>Training Scenario:</strong> This page would be catastrophic if exposed in production.
    It reveals environment, database credentials, PHP version, loaded extensions, and request headers.
    This is what <code>APP_DEBUG=true</code> combined with verbose error pages can expose.
</div>

<div class="card mb-3">
    <div class="card-header">Application Environment</div>
    <div class="card-body">
        <table class="table">
            <tr><th>app_env</th><td><code>{{ $debugInfo['app_env'] }}</code></td></tr>
            <tr><th>app_debug</th><td><code>{{ $debugInfo['app_debug'] ? 'true' : 'false' }}</code></td></tr>
            <tr><th>app_key (partial)</th><td><code>{{ $debugInfo['app_key_partial'] }}</code></td></tr>
            <tr><th>db_connection</th><td><code>{{ $debugInfo['db_connection'] }}</code></td></tr>
            <tr><th>db_host</th><td><code>{{ $debugInfo['db_host'] }}</code></td></tr>
            <tr><th>db_database</th><td><code>{{ $debugInfo['db_database'] }}</code></td></tr>
            <tr><th>php_version</th><td><code>{{ $debugInfo['php_version'] }}</code></td></tr>
            <tr><th>server_software</th><td><code>{{ $debugInfo['server_software'] }}</code></td></tr>
            <tr><th>session_driver</th><td><code>{{ $debugInfo['session_driver'] }}</code></td></tr>
        </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">Request Headers</div>
    <div class="card-body">
        <pre>{{ json_encode($debugInfo['request_headers'], JSON_PRETTY_PRINT) }}</pre>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('debug.error') }}" class="btn btn-danger">
        Trigger Error (shows Laravel debug screen with APP_DEBUG=true)
    </a>
</div>
@endsection
