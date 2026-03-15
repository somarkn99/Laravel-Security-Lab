@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<h2>Contact Us</h2>

<div class="training-note">
    <strong>Training Issues in this form:</strong>
    <ul>
        <li>No input validation (empty or malicious input accepted)</li>
        <li>Raw SQL query in controller - SQL injection vulnerable</li>
        <li>Try message: <code>' OR '1'='1</code> or <code>'; DROP TABLE contacts; --</code></li>
        <li>Stored messages displayed with <code>&#123;!! !!&#125;</code> below (XSS risk)</li>
    </ul>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Contact Form <span class="vulnerability-badge">VULN: SQL Injection</span></div>
            <div class="card-body">
                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Your name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="your@email.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="4"
                                  placeholder="Your message..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- XSS VULNERABILITY DEMONSTRATION --}}
{{-- In a real stored-XSS scenario, these messages would be displayed with {!! !!} --}}
{{-- The training note below demonstrates the concept --}}
<div class="card mt-4">
    <div class="card-header">About XSS in stored messages</div>
    <div class="card-body training-note">
        <p>If submitted messages were displayed using <code>&#123;!! $message !!&#125;</code> instead of
        <code>&#123;&#123; $message &#125;&#125;</code>, any HTML/JavaScript in the message would execute in the browser.</p>
        <p>Example malicious input: <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code></p>
        <p>Laravel's <code>&#123;&#123; &#125;&#125;</code> syntax escapes HTML entities automatically.
        Only use <code>&#123;!! !!&#125;</code> for trusted content you've already sanitized.</p>
    </div>
</div>
@endsection
