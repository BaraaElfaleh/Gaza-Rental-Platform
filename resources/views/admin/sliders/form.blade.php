@extends('admin._layout')
@section('title', __('Sliders').' | Aqar')
@section('page_name', __('Sliders'))
@section('panel')
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.sliders.update', $item) : route('admin.sliders.store') }}">
@csrf
@if($item->exists) @method('PUT') @endif
<label>{{ __('Title') }}<input name="title" value="{{ old('title', $item->title) }}" required></label>
<label>{{ __('Description') }}<textarea name="description">{{ old('description', $item->description) }}</textarea></label>
<label>{{ __('Image') }}<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
@if($item->image)<p><img src="{{ $item->imageUrl() }}" alt="" style="max-width:240px"></p>@endif
<button class="btn btn-primary">{{ __('Save') }}</button>
<a class="btn btn-outline" href="{{ route('admin.sliders.index') }}">{{ __('Cancel') }}</a>
</form>
@endsection
