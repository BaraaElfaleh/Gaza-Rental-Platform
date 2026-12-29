@extends('admin._layout')
@section('title', __('Cities').' | Aqar')
@section('page_name', __('Cities'))
@section('panel')
<form method="POST" action="{{ $item->exists ? route('admin.cities.update', $item) : route('admin.cities.store') }}">
@csrf
@if($item->exists) @method('PUT') @endif
<label>{{ __('City') }}<input name="city_name" value="{{ old('city_name', $item->city_name) }}" required></label>
<label>{{ __('Code') }}<input name="code" value="{{ old('code', $item->code) }}" required></label>
<button class="btn btn-primary">{{ __('Save') }}</button>
<a class="btn btn-outline" href="{{ route('admin.cities.index') }}">{{ __('Cancel') }}</a>
</form>
@endsection
