@extends('admin._layout')
@section('title', __('Sliders').' | Aqar')
@section('page_name', __('Sliders'))
@section('panel')
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.sliders.update', $item) : route('admin.sliders.store') }}">
@csrf
@if($item->exists) @method('PUT') @endif
<label>{{ __('Title') }}<input name="title" value="{{ old('title', $item->title) }}" required></label>
<label>{{ __('Description') }}<textarea name="description">{{ old('description', $item->description) }}</textarea></label>
<label class="dropzone">{{ __('Drop an image here or click to choose') }}
<small>JPG, PNG, WEBP — 2MB</small>
<input type="file" name="image" accept="image/jpeg,image/png,image/webp">
<img alt="" @if($item->image) src="{{ $item->imageUrl() }}" @else hidden @endif></label>
<button class="btn btn-primary">{{ __('Save') }}</button>
<a class="btn btn-outline" href="{{ route('admin.sliders.index') }}">{{ __('Cancel') }}</a>
</form>
@endsection
