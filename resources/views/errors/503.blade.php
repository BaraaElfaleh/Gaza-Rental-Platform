@extends('layouts.app')
@section('title', '503 · We’ll be right back | Aqar')
@section('content')
<div class="error-page"><a class="brand auth-brand" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>Find a place to belong</small></span></a>
<div class="error-art"><div class="error-orbit orbit-one"></div><div class="error-orbit orbit-two"></div><div class="error-code">503</div><div class="error-symbol">⚙</div></div>
<span class="eyebrow">A LITTLE DETOUR</span><h1>We’ll be right back</h1><h2>Aqar is temporarily unavailable.</h2><p>We’re doing a little maintenance. Please check back soon.</p>
<div class="error-actions"><a class="btn btn-primary" href="/">Back to homepage</a><button class="btn btn-outline" onclick="history.back()">Go back</button></div><small class="muted">Error 503 · Aqar support</small></div>
@endsection
