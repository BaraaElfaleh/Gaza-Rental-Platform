@extends('layouts.app')
@section('title', '404 · Page not found | Aqar')
@section('content')
<div class="error-page"><a class="brand auth-brand" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>Find a place to belong</small></span></a>
<div class="error-art"><div class="error-orbit orbit-one"></div><div class="error-orbit orbit-two"></div><div class="error-code">404</div><div class="error-symbol">⌕</div></div>
<span class="eyebrow">A LITTLE DETOUR</span><h1>Page not found</h1><h2>Looks like this page has moved or doesn’t exist.</h2><p>Let’s get you back to a place you know.</p>
<div class="error-actions"><a class="btn btn-primary" href="/">Back to homepage</a><button class="btn btn-outline" onclick="history.back()">Go back</button></div><small class="muted">Error 404 · Aqar support</small></div>
@endsection
