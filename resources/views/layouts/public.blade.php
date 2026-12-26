@extends('layouts.app')
@section('content')
<header class="public-header">
    <a class="brand" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>Find a place to belong</small></span></a>
    <button class="mobile-menu-btn" data-menu-toggle aria-label="Open menu">☰</button>
    <nav class="public-nav" data-menu>
        <a href="/">Home</a><a href="/properties">Properties</a><a href="/promotions">Offers</a><a href="/about">About</a><a href="/contact">Contact</a>
    </nav>
    <div class="header-actions">
        <button class="icon-btn" data-theme-toggle title="Toggle theme">◐</button>
        <a class="lang-link" href="?lang=ar">عربي</a>
        <a class="btn btn-ghost btn-sm" href="/login">Sign in</a>
        <a class="btn btn-primary btn-sm" href="/register">Get started</a>
    </div>
</header>
<main>@yield('page')</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div><a class="brand brand-light" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>Find a place to belong</small></span></a><p>Discover spaces that fit your life, your plans and your budget.</p></div>
        <div><b>Explore</b><a href="/properties">Browse properties</a><a href="/promotions">Special offers</a><a href="/about">About Aqar</a></div>
        <div><b>Support</b><a href="/contact">Contact us</a><a href="/assistant">AI assistant</a><a href="/login">Your account</a></div>
        <div><b>Get in touch</b><span>hello@aqar.example</span><span>Gaza, Palestine</span></div>
    </div>
    <div class="container footer-bottom"><span>© {{ date('Y') }} Aqar. All rights reserved.</span><span>Made for better renting.</span></div>
</footer>
@endsection
