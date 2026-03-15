@extends('layouts.app')

@section('title', 'Admin Settings')

@section('content')
<h2>Application Settings</h2>

<div class="training-note">
    <strong>Training Issues:</strong>
    <ul>
        <li>This page exposes sensitive config values (partial APP_KEY, DB host/name)</li>
        <li>Uses <code>is_admin</code> check instead of <code>role === 'admin'</code> - inconsistency</li>
        <li>If <code>is_admin</code> is NULL/false but <code>role</code> is 'admin', this page would be denied</li>
        <li>Never expose configuration values in a UI</li>
    </ul>
</div>

<div class="card">
    <div class="card-header">Configuration Values <span class="vulnerability-badge">SENSITIVE INFO</span></div>
    <div class="card-body">
        <table class="table">
            @foreach($config as $key => $value)
                <tr>
                    <th>{{ $key }}</th>
                    <td><code>{{ $value }}</code></td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection
