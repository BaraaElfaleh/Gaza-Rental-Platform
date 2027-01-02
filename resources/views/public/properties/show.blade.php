@extends('layouts.public')
@section('title', $property->title.' | Aqar')
@section('page')
<section class="block">
<a class="nav-line" href="/properties">{{ __('Back to properties') }}</a>
<h1>{{ $property->title }}</h1>
<p class="muted">{{ $property->address?->city?->city_name }}</p>
<div class="feature">
<div><p>{{ __(ucfirst($property->property_type)) }}, {{ __('Rooms') }}: {{ $property->rooms_count }}, {{ $property->area_sqm }} m²</p><p>{{ $property->description }}</p></div>
<aside class="form-card">@foreach($property->prices as $price)<p class="price">${{ number_format($price->price) }} <small>/ {{ __(ucfirst($price->rental_period)) }}@if($price->season_type !== 'regular') ({{ $price->season_type }})@endif</small></p>@endforeach
@if(!auth()->check() || auth()->user()->role === 'tenant')
<a class="btn btn-primary" href="/tenant/properties/{{ $property->id }}/book">{{ __('Book now') }}</a>
@endif
<a class="btn btn-outline" href="/contact">{{ __('Contact us') }}</a></aside>
</div>
</section>
@endsection