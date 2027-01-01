@extends('admin._layout')
@section('page_name', __('Services'))

@section('panel')
<div class="panel-heading">
    <h2>{{ __('Service details') }}</h2>
    <a class="btn btn-outline" href="{{ route('admin.services.index') }}">{{ __('Back') }}</a>
</div>

<div class="table-scroll">
    <table class="data-table">
        <tr>
            <th>{{ __('Name') }}</th>
            <td>{{ $service->name }}</td>
        </tr>
        <tr>
            <th>{{ __('Category') }}</th>
            <td>{{ $service->category }}</td>
        </tr>
        <tr>
            <th>{{ __('Description') }}</th>
            <td>{{ $service->description ?? '-' }}</td>
        </tr>
        <tr>
            <th>{{ __('Status') }}</th>
            <td>{{ $service->status ? __('Active') : __('Inactive') }}</td>
        </tr>
        <tr>
            <th>{{ __('Bookings') }}</th>
            <td>{{ $service->bookings()->count() }}</td>
        </tr>
    </table>
</div>
@endsection