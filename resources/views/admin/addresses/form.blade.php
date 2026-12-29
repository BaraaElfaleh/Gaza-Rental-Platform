@extends('admin._layout')
@section('title', __('Areas').' | Aqar')
@section('page_name', __('Areas'))
@section('panel')
<form method="POST" action="{{ $item->exists ? route('admin.addresses.update', $item) : route('admin.addresses.store') }}">
@csrf
@if($item->exists) @method('PUT') @endif
<label>{{ __('City') }}<select name="city_id" required>
@foreach($cities as $city)
<option value="{{ $city->id }}" @selected(old('city_id', $item->city_id) == $city->id)>{{ $city->city_name }}</option>
@endforeach
</select></label>
<label>{{ __('District') }}<input name="district" value="{{ old('district', $item->district) }}" required></label>
<label>{{ __('Street') }}<input name="street" value="{{ old('street', $item->street) }}" required></label>
<button class="btn btn-primary">{{ __('Save') }}</button>
<a class="btn btn-outline" href="{{ route('admin.addresses.index') }}">{{ __('Cancel') }}</a>
</form>
@endsection
