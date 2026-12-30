@extends('admin._layout')
@section('title', __('Cities').' | Aqar')
@section('page_name', __('Cities'))
@section('panel')
<div class="panel-heading"><div><h2>{{ __('Cities') }}</h2></div><div><a class="btn btn-outline" href="{{ route('admin.addresses.index') }}">{{ __('Manage areas') }}</a> <a class="btn btn-primary" href="{{ route('admin.cities.create') }}">{{ __('Add new') }}</a></div></div>
<form class="toolbar" method="GET"><input name="search" value="{{ $search }}" placeholder="{{ __('Search') }}"><button class="btn btn-outline btn-sm">{{ __('Search') }}</button></form>
<div class="table-scroll"><table class="data-table">
<thead><tr><th>{{ __('City') }}</th><th>{{ __('Code') }}</th><th>{{ __('Areas') }}</th><th></th></tr></thead>
<tbody>
@forelse($items as $item)
<tr><td>{{ $item->city_name }}</td><td>{{ $item->code }}</td><td>{{ $item->addresses_count }}</td><td><a class="btn btn-outline btn-sm" href="{{ route('admin.cities.edit', $item) }}">{{ __('Edit') }}</a>
<form method="POST" action="{{ route('admin.cities.destroy', $item) }}" style="display:inline" data-confirm="{{ __('Are you sure?') }}" data-yes="{{ __('Delete') }}" data-no="{{ __('Cancel') }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">{{ __('Delete') }}</button></form></td></tr>
@empty
<tr><td colspan="4">{{ __('No records found.') }}</td></tr>
@endforelse
</tbody></table></div>
<div class="table-footer">{{ $items->links('pagination::simple-default') }}</div>
@endsection
