@php
$role = auth()->user()->role;
$workspace = $roleLabel = __($role);
$navigation = [['label' => __('Overview'), 'url' => "/$role", 'icon' => '▦'], ['label' => __('Profile'), 'url' => "/$role/profile", 'icon' => '♙']];
@endphp
@extends('layouts.dashboard', compact('workspace', 'roleLabel', 'navigation'))
@section('title', __('Profile').' | Aqar')
@section('page')
<div class="page-title-row"><h1>{{ __('Profile') }}</h1></div>
@include('partials.flash')
<div class="panel"><form method="POST" action="/profile">@csrf @method('PUT')
<label>{{ __('Name') }}<input name="name" value="{{ old('name', auth()->user()->name) }}" required></label><label>{{ __('Phone number') }}<input name="phone" value="{{ old('phone', auth()->user()->phone) }}"></label>
<button class="btn btn-primary">{{ __('Save') }}</button></form></div>
<div class="panel"><form method="POST" action="/profile/password">@csrf @method('PUT')
<label>{{ __('Current password') }}<input name="current_password" type="password" required></label><label>{{ __('New password') }}<input name="password" type="password" required></label><label>{{ __('Confirm password') }}<input name="password_confirmation" type="password" required></label>
<button class="btn btn-outline">{{ __('Update password') }}</button></form></div>
@endsection
