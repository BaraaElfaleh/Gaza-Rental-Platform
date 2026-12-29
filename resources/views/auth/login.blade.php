@extends('layouts.app')
@section('title', 'Welcome back | Aqar')
@section('content')
<div class="auth-shell"><a class="brand auth-brand" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>Find a place to belong</small></span></a><div class="auth-card"><span class="eyebrow">YOUR SPACE STARTS HERE</span><h1>{{ __('Welcome back') }}</h1><p class="muted">Sign in to continue your Aqar journey.</p>
@include('partials.flash')
<form method="POST" action="/login">@csrf<label>{{ __('Email address') }}<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label><label>{{ __('Password') }}<input type="password" name="password" required autocomplete="current-password"></label><div class="form-inline"><label class="check-label"><input type="checkbox" name="remember"> {{ __('Remember me') }}</label><a href="/forgot-password">{{ __('Forgot password?') }}</a></div><button class="btn btn-primary btn-block">{{ __('Sign in') }}</button><p class="auth-switch">New to Aqar? <a href="/register">{{ __('Create an account') }}</a></p></form></div><p class="auth-foot">© {{ date('Y') }} Aqar · <a href="/contact">Need help?</a></p></div>
@endsection
