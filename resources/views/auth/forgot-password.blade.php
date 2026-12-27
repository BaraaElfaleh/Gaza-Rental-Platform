@extends('layouts.app')
@section('title', 'Reset your password | Aqar')
@section('content')
<div class="auth-shell"><a class="brand auth-brand" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>Find a place to belong</small></span></a><div class="auth-card"><span class="eyebrow">YOUR SPACE STARTS HERE</span><h1>Reset your password</h1><p class="muted">Enter your email and we’ll send a reset link.</p>
@include('partials.flash')
<form method="POST" action="/forgot-password">@csrf<label>Email address<input type="email" name="email" required></label><button class="btn btn-primary btn-block">Send reset link</button><p class="auth-switch"><a href="/login">← Back to sign in</a></p></form></div><p class="auth-foot">© {{ date('Y') }} Aqar · <a href="/contact">Need help?</a></p></div>
@endsection
