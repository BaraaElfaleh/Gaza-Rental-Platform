@extends('layouts.app')
@section('title', '500 · Something went wrong | Aqar')
@section('content')
<div class="error-page"><a class="brand auth-brand" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>Find a place to belong</small></span></a>
<div class="error-art"><div class="error-orbit orbit-one"></div><div class="error-orbit orbit-two"></div><div class="error-code">500</div><div class="error-symbol">⚡</div></div>
<span class="eyebrow">A LITTLE DETOUR</span><h1>Something went wrong</h1><h2>We hit an unexpected problem.</h2><p>Our team can investigate this. Please try again shortly.</p>
<div class="error-actions"><a class="btn btn-primary" href="/">Back to homepage</a><button class="btn btn-outline" onclick="history.back()">Go back</button></div><small class="muted">Error 500 · Aqar support</small></div>
@endsection
