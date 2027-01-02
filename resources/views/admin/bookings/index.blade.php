@extends('admin._layout')
@section('page_name', __('Bookings'))

@section('panel')
<div class="panel-heading">
    <h2>{{ __('Bookings list') }}</h2>
</div>

<div class="table-scroll">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('Tenant') }}</th>
                <th>{{ __('Property') }}</th>
                <th>{{ __('Start date') }}</th>
                <th>{{ __('End date') }}</th>
                <th>{{ __('Total') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
            <tr>
                <td>{{ $bookings->firstItem() + $loop->index }}</td>
                <td>{{ $booking->tenant->name }}</td>
                <td>{{ $booking->property->title }}</td>
                <td>{{ $booking->start_date->format('Y-m-d') }}</td>
                <td>{{ $booking->end_date->format('Y-m-d') }}</td>
                <td>${{ number_format($booking->total_price, 2) }}</td>
                <td>{{ __($booking->status) }}</td>
                <td>
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.bookings.show', $booking->id) }}">{{ __('View') }}</a>
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.bookings.edit', $booking->id) }}">{{ __('Edit') }}</a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="confirmDestroy('{{ route('admin.bookings.destroy', $booking->id) }}', this)">{{ __('Delete') }}</button>
                </td>
            </tr>
            @empty
            <tr><td colspan="8">{{ __('No records found.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $bookings->links('pagination::simple-default') }}
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/crud.js') }}"></script>
@endpush