@extends('admin._layout')
@section('title', __('Sliders').' | Aqar')
@section('page_name', __('Sliders'))
@section('panel')
<div class="panel-heading"><div><h2>{{ __('Sliders') }}</h2></div><div><a class="btn btn-primary" href="{{ route('admin.sliders.create') }}">{{ __('Add new') }}</a></div></div>
<div class="table-scroll"><table class="data-table">
<thead><tr><th>{{ __('Image') }}</th><th>{{ __('Title') }}</th><th></th></tr></thead>
<tbody>
@forelse($items as $item)
<tr><td>@if($item->image)<img src="{{ $item->imageUrl() }}" alt="" style="width:120px;height:60px;object-fit:cover">@else — @endif</td><td>{{ $item->title }}</td>
<td><a class="btn btn-outline btn-sm" href="{{ route('admin.sliders.edit', $item) }}">{{ __('Edit') }}</a>
<form method="POST" action="{{ route('admin.sliders.destroy', $item) }}" style="display:inline" data-confirm="{{ __('Are you sure?') }}" data-yes="{{ __('Delete') }}" data-no="{{ __('Cancel') }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">{{ __('Delete') }}</button></form></td></tr>
@empty
<tr><td colspan="3">{{ __('No records found.') }}</td></tr>
@endforelse
</tbody></table></div>
<div class="table-footer">{{ $items->links('pagination::simple-default') }}</div>
@endsection
