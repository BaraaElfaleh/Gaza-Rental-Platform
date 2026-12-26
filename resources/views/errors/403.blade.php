@extends('layouts.app')
@section('title', '403 · Access restricted | Aqar')
@section('content')
<div class="error-page"><a class="brand auth-brand" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>Find a place to belong</small></span></a>
<div class="error-art"><div class="error-orbit orbit-one"></div><div class="error-orbit orbit-two"></div><div class="error-code">403</div><div class="error-symbol">⌑</div></div>
<span class="eyebrow">A LITTLE DETOUR</span><h1>Access restricted</h1><h2>You don’t have permission to view this page.</h2><p>The page may be reserved for another account role.</p>
<div class="error-actions"><a class="btn btn-primary" href="/">Back to homepage</a><button class="btn btn-outline" onclick="history.back()">Go back</button></div><small class="muted">Error 403 · Aqar support</small></div>
@endsection
