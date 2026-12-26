@extends('layouts.app')
@section('content')
<div class="dashboard-shell">
    <aside class="sidebar" data-sidebar>
        <a class="brand sidebar-brand" href="/"><span class="brand-mark">⌂</span><span>Aqar <b>عقار</b><small>{{ $workspace ?? 'Workspace' }}</small></span></a>
        <div class="sidebar-label">WORKSPACE</div>
        @foreach(($navigation ?? []) as $item)
            <a class="side-link {{ request()->is(ltrim($item['url'] ?? '', '/')) ? 'active' : '' }}" href="{{ $item['url'] ?? '#' }}">
                <span class="side-icon">{{ $item['icon'] ?? '•' }}</span>{{ $item['label'] ?? 'Page' }}
                @if(!empty($item['badge']))<span class="side-badge">{{ $item['badge'] }}</span>@endif
            </a>
        @endforeach
        <div class="sidebar-bottom">
            <div class="help-card"><span class="help-icon">✦</span><b>Need a hand?</b><p>Our support team is here to help.</p><a href="/contact">Contact support →</a></div>
            <a class="side-link" href="/profile"><span class="side-icon">◎</span>My profile</a>
            <form method="POST" action="/logout">@csrf<button class="side-link side-button" type="submit"><span class="side-icon">↪</span>Sign out</button></form>
        </div>
    </aside>
    <section class="dashboard-main">
        <header class="dashboard-topbar">
            <button class="icon-btn mobile-only" data-sidebar-toggle>☰</button>
            <div class="breadcrumb"><span>Aqar</span><i>/</i><b>@yield('page_name', 'Dashboard')</b></div>
            <div class="topbar-actions">
                <button class="icon-btn" data-theme-toggle title="Toggle theme">◐</button>
                <button class="icon-btn notification-btn" title="Notifications">♧<em></em></button>
                <div class="user-menu"><span class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span><span><b>{{ auth()->user()->name ?? 'Aqar User' }}</b><small>{{ $roleLabel ?? 'Account' }}</small></span></div>
            </div>
        </header>
        <main class="dashboard-content">@yield('page')</main>
    </section>
</div>
@endsection
