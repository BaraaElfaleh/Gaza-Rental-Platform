@extends('layouts.app')
@section('content')
<header class="public-header">
    <a class="brand" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>{{ __('Find a place to belong') }}</small></span></a>
    <button class="mobile-menu-btn" data-menu-toggle aria-label="Open menu">☰</button>
    <nav class="public-nav" data-menu>
        <a href="/" @if(request()->is('/')) aria-current="page" @endif>{{ __('Home') }}</a><a href="/properties" @if(request()->is('properties*')) aria-current="page" @endif>{{ __('Properties') }}</a><a href="/about" @if(request()->is('about*')) aria-current="page" @endif>{{ __('About') }}</a><a href="/contact" @if(request()->is('contact*')) aria-current="page" @endif>{{ __('Contact') }}</a>
    </nav>
    <div class="header-actions">
        <button class="icon-btn" data-theme-toggle title="Toggle theme">◐</button>
        <a class="lang-link" href="/lang/{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}">{{ app()->getLocale() === 'ar' ? 'English' : 'عربي' }}</a>
        @guest<a class="btn btn-ghost btn-sm" href="/login">{{ __('Sign in') }}</a>
        <a class="btn btn-primary btn-sm" href="/register">{{ __('Get started') }}</a>@else<a class="btn btn-ghost btn-sm" href="{{ auth()->user()->homePath() }}">{{ __('My account') }}</a><form method="POST" action="/logout">@csrf<button class="btn btn-primary btn-sm">{{ __('Sign out') }}</button></form>@endguest
    </div>
</header>
<main>@yield('page')</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div><a class="brand brand-light" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>{{ __('Find a place to belong') }}</small></span></a><p>{{ __('Discover spaces that fit your life, your plans and your budget.') }}</p></div>
        <div><b>{{ __('Explore') }}</b><a href="/properties">{{ __('Browse properties') }}</a><a href="/about">{{ __('About Aqar') }}</a></div>
        <div><b>{{ __('Support') }}</b><a href="/contact">{{ __('Contact us') }}</a><a href="/assistant">{{ __('AI assistant') }}</a><a href="/login">{{ __('Your account') }}</a></div>
        <div><b>{{ __('Get in touch') }}</b><span>hello@aqar.example</span><span>Gaza, Palestine</span></div>
    </div>
    <div class="container footer-bottom"><span>© {{ date('Y') }} Aqar. {{ __('All rights reserved.') }}</span><span>{{ __('Made for better renting.') }}</span></div>
</footer>
@endsection
