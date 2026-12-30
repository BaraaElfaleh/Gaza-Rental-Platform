@extends('layouts.dashboard')
@section('title', 'Admin overview | Aqar')
@section('page_name', 'Admin overview')
@section('page')
@php
$workspace = 'Administration';
$roleLabel = 'Administrator';
$navigation = [['label'=>'Overview','url'=>'/admin','icon'=>'▦'], ['label'=>'Property approvals','url'=>'/admin/properties','icon'=>'⌂'], ['label'=>'Users','url'=>'/admin/users','icon'=>'♙'], ['label'=>'Bookings','url'=>'/admin/bookings','icon'=>'▣'], ['label'=>'Payments','url'=>'/admin/payments','icon'=>'＄'], ['label'=>'Cities & areas','url'=>'/admin/cities','icon'=>'⌖'], ['label'=>'Sliders','url'=>'/admin/sliders','icon'=>'▤'], ['label'=>'Services','url'=>'/admin/services','icon'=>'✧'], ['label'=>'Rental agents','url'=>'/admin/agents','icon'=>'♧'], ['label'=>'Contact messages','url'=>'/admin/contacts','icon'=>'✉'], ['label'=>'Reports','url'=>'/admin/reports','icon'=>'▥'], ['label'=>'Settings','url'=>'/admin/settings','icon'=>'⚙']];
@endphp
<div class="page-title-row"><div><span class="eyebrow">ADMINISTRATOR WORKSPACE</span><h1>Admin overview</h1><p class="muted">Here’s what’s happening with your account today.</p></div><div class="title-actions">@yield('title_actions')</div></div>
@include('partials.flash')

<div class="stats-grid">
<a class="stat-card" href="/admin/users"><small>{{ __('Users') }}</small><strong>{{ \Illuminate\Support\Facades\DB::table('users')->count() }}</strong></a>
<a class="stat-card" href="/admin/properties"><small>{{ __('Properties') }}</small><strong>{{ \Illuminate\Support\Facades\DB::table('properties')->count() }}</strong></a>
<a class="stat-card" href="/admin/bookings"><small>{{ __('Bookings') }}</small><strong>{{ \Illuminate\Support\Facades\DB::table('bookings')->count() }}</strong></a>
<a class="stat-card" href="/admin/cities"><small>{{ __('Cities') }}</small><strong>{{ \Illuminate\Support\Facades\DB::table('cities')->count() }}</strong></a>
</div>

@endsection
