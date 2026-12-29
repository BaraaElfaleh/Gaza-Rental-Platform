@extends('admin._layout')
@section('title', __('Users').' | Aqar')
@section('page_name', __('Users'))
@section('panel')
<div class="panel-heading"><div><h2>{{ __('Users') }}</h2></div></div>
<form class="toolbar" method="GET"><input name="search" value="{{ $search }}" placeholder="{{ __('Search') }}"><button class="btn btn-outline btn-sm">{{ __('Search') }}</button></form>
<div class="table-scroll"><table class="data-table">
<thead><tr><th>{{ __('Name') }}</th><th>{{ __('Email address') }}</th><th>{{ __('Role') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
<tbody>
@forelse($items as $item)
<tr><td>{{ $item->name }}</td><td>{{ $item->email }}</td><td>{{ __($item->role) }}</td>
<td><span class="status {{ $item->is_active ? 'status-success' : '' }}">{{ $item->is_active ? __('Active') : __('Disabled') }}</span></td>
<td><a class="btn btn-outline btn-sm" href="{{ route('admin.users.edit', $item) }}">{{ __('Edit') }}</a></td></tr>
@empty
<tr><td colspan="5">{{ __('No records found.') }}</td></tr>
@endforelse
</tbody></table></div>
<div class="table-footer">{{ $items->links('pagination::simple-default') }}</div>
@endsection
