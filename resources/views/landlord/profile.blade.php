@extends('layouts.dashboard')
@section('title', 'My profile | Aqar')
@section('page_name', 'My profile')
@section('page')
@php
$workspace = 'Landlord';
$roleLabel = 'Landlord';
$navigation = [['label'=>'Overview','url'=>'/landlord','icon'=>'▦'], ['label'=>'My properties','url'=>'/landlord/properties','icon'=>'⌂'], ['label'=>'Bookings','url'=>'/landlord/bookings','icon'=>'▣'], ['label'=>'Prices & services','url'=>'/landlord/pricing','icon'=>'＄'], ['label'=>'Promotions','url'=>'/landlord/promotions','icon'=>'✧'], ['label'=>'Ads','url'=>'/landlord/ads','icon'=>'▣'], ['label'=>'Reviews','url'=>'/landlord/reviews','icon'=>'☆'], ['label'=>'Profile','url'=>'/landlord/profile','icon'=>'♙']];
@endphp
<div class="page-title-row"><div><span class="eyebrow">LANDLORD WORKSPACE</span><h1>My profile</h1><p class="muted">Here’s what’s happening with your account today.</p></div><div class="title-actions">@yield('title_actions')</div></div>
@include('partials.flash')

<div class="panel form-panel"><div class="panel-heading"><div><h2>Personal information</h2><p class="muted">Keep your account details up to date.</p></div></div>
<form class="form-grid" method="POST" action="#">@csrf
<label>Full name<input name="name" value="{{ auth()->user()->name ?? '' }}"></label><label>Email address<input type="email" name="email" value="{{ auth()->user()->email ?? '' }}"></label><label>Phone number<input name="phone"></label><label>Account role<input value="{{ $roleLabel ?? 'User' }}" disabled></label><label class="span-2">About me<textarea rows="4" name="bio"></textarea></label>
<div class="span-2 form-actions"><button class="btn btn-primary">Save changes</button></div></form></div>
<div class="panel form-panel"><h2>Security</h2><form class="form-grid"><label>Current password<input type="password"></label><label>New password<input type="password"></label><div class="span-2 form-actions"><button class="btn btn-outline">Update password</button></div></form></div>

@endsection
