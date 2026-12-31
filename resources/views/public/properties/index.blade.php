@extends('layouts.public')
@section('title', __('Properties').' | Aqar')
@section('page')
<section class="block">
<div class="block-head"><h1>{{ __('Properties') }}</h1></div>
<form class="filters" method="GET">
    <input name="q" value="{{ request('q') }}" placeholder="{{ __('Search by title') }}" aria-label="{{ __('Search by title') }}">
    <select name="city" aria-label="{{ __('City') }}"><option value="">{{ __('Any city') }}</option>@foreach($cities as $city)<option value="{{ $city->code }}" @selected(request('city')==$city->code)>{{ $city->city_name }}</option>@endforeach</select>
    <select name="type" aria-label="{{ __('Type') }}"><option value="">{{ __('All types') }}</option>@foreach(['apartment','villa','studio','office','land'] as $t)<option value="{{ $t }}" @selected(request('type')==$t)>{{ __(ucfirst($t)) }}</option>@endforeach</select>
    <select name="period" aria-label="{{ __('Rental period') }}"><option value="">{{ __('Any period') }}</option>@foreach(['daily','monthly','yearly'] as $t)<option value="{{ $t }}" @selected(request('period')==$t)>{{ __(ucfirst($t)) }}</option>@endforeach</select>
    <button class="btn btn-primary">{{ __('Apply filters') }}</button>
</form>
<div class="property-grid">@foreach($properties as $property) @include('partials.property-card') @endforeach</div>
@if($properties->isEmpty())<p>{{ __('No properties match.') }} <a class="nav-line" href="/properties">{{ __('Clear filters') }}</a></p>@endif
{{ $properties->links() }}
</section>
@endsection
