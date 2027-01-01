@extends('admin._layout')
@section('page_name', __('Services'))

@section('panel')
<div class="panel-heading">
    <h2>{{ __('Services list') }}</h2>
    <a class="btn btn-primary" href="{{ route('admin.services.create') }}">{{ __('Add service') }}</a>
</div>

<div class="table-scroll">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('Name') }}</th>
                <th>{{ __('Category') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $service)
            <tr>
                <td>{{ $services->firstItem() + $loop->index }}</td>
                <td>{{ $service->name }}</td>
                <td>{{ $service->category }}</td>
                <td>{{ $service->status ? __('Active') : __('Inactive') }}</td>
                <td>
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.services.show', $service->id) }}">{{ __('View') }}</a>
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.services.edit', $service->id) }}">{{ __('Edit') }}</a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="confirmDestroy('{{ route('admin.services.destroy', $service->id) }}', this)">{{ __('Delete') }}</button>
                </td>
            </tr>
            @empty
            <tr><td colspan="5">{{ __('No records found.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $services->links('pagination::simple-default') }}
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/crud.js') }}"></script>
@endpush