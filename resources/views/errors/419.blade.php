@extends('layouts.app')
@section('title', '419 · Session expired | Aqar')
@section('content')
<div class="error-page"><a class="brand auth-brand" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>Find a place to belong</small></span></a>
<div class="error-art"><div class="error-orbit orbit-one"></div><div class="error-orbit orbit-two"></div><div class="error-code">419</div><div class="error-symbol">◷</div></div>
<span class="eyebrow">A LITTLE DETOUR</span><h1>Session expired</h1><h2>Your session needs a refresh.</h2><p>Please go back, refresh the page and try again.</p>
<div class="error-actions"><a class="btn btn-primary" href="/">Back to homepage</a><button class="btn btn-outline" onclick="history.back()">Go back</button></div><small class="muted">Error 419 · Aqar support</small></div>
@endsection
