@extends('admin._layout')
@section('title', __('Areas').' | Aqar')
@section('page_name', __('Areas'))
@section('panel')
<div class="panel-heading"><div><h2>{{ __('Areas') }}</h2></div><div><a class="btn btn-outline" href="{{ route('admin.cities.index') }}">{{ __('Cities') }}</a> <a class="btn btn-primary" href="{{ route('admin.addresses.create') }}">{{ __('Add new') }}</a></div></div>
<form class="toolbar" method="GET"><input name="search" value="{{ $search }}" placeholder="{{ __('Search') }}"><button class="btn btn-outline btn-sm">{{ __('Search') }}</button></form>
<div class="table-scroll"><table class="data-table">
<thead><tr><th>{{ __('City') }}</th><th>{{ __('District') }}</th><th>{{ __('Street') }}</th><th></th></tr></thead>
<tbody>
@forelse($items as $item)
<tr><td>{{ $item->city->city_name }}</td><td>{{ $item->district }}</td><td>{{ $item->street }}</td><td><a class="btn btn-outline btn-sm" href="{{ route('admin.addresses.edit', $item) }}">{{ __('Edit') }}</a>
<form method="POST" action="{{ route('admin.addresses.destroy', $item) }}" style="display:inline" data-confirm="{{ __('Are you sure?') }}" data-yes="{{ __('Delete') }}" data-no="{{ __('Cancel') }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">{{ __('Delete') }}</button></form></td></tr>
@empty
<tr><td colspan="4">{{ __('No records found.') }}</td></tr>
@endforelse
</tbody></table></div>
<div class="table-footer">{{ $items->links('pagination::simple-default') }}</div>
@endsection
