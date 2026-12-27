@extends('layouts.app')
@section('title', 'Create your account | Aqar')
@section('content')
<div class="auth-shell"><a class="brand auth-brand" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>Find a place to belong</small></span></a><div class="auth-card"><span class="eyebrow">YOUR SPACE STARTS HERE</span><h1>Create your account</h1><p class="muted">Join Aqar and make your next move easier.</p>
@include('partials.flash')
<form method="POST" action="/register">@csrf<label>Full name<input name="name" required></label><label>Email address<input type="email" name="email" required></label><label>Phone number<input name="phone"></label><label>I want to<select name="role"><option value="tenant">Rent a property</option><option value="landlord">List my property</option></select></label><label>Password<input type="password" name="password" required></label><label>Confirm password<input type="password" name="password_confirmation" required></label><label class="check-label"><input type="checkbox" required> I agree to the terms and privacy policy.</label><button class="btn btn-primary btn-block">Create account</button><p class="auth-switch">Already registered? <a href="/login">Sign in</a></p></form></div><p class="auth-foot">© {{ date('Y') }} Aqar · <a href="/contact">Need help?</a></p></div>
@endsection
