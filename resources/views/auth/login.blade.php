@extends('layouts.app')
@section('title', 'Welcome back | Aqar')
@section('content')
<div class="auth-shell"><a class="brand auth-brand" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>Find a place to belong</small></span></a><div class="auth-card"><span class="eyebrow">YOUR SPACE STARTS HERE</span><h1>Welcome back</h1><p class="muted">Sign in to continue your Aqar journey.</p>
@include('partials.flash')
<form method="POST" action="/login">@csrf<label>Email address<input type="email" name="email" required autocomplete="email"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><div class="form-inline"><label class="check-label"><input type="checkbox" name="remember"> Remember me</label><a href="/forgot-password">Forgot password?</a></div><button class="btn btn-primary btn-block">Sign in</button><p class="auth-switch">New to Aqar? <a href="/register">Create an account</a></p></form></div><p class="auth-foot">© { date('Y') } Aqar · <a href="/contact">Need help?</a></p></div>
@endsection
