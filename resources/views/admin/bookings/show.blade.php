@extends('admin._layout')
@section('page_name', __('Bookings'))

@section('panel')
<div class="panel-heading">
    <h2>{{ __('Booking details') }}</h2>
    <a class="btn btn-outline" href="{{ route('admin.bookings.index') }}">{{ __('Back') }}</a>
</div>

<div class="table-scroll">
    <table class="data-table">
        <tr>
            <th>{{ __('Tenant') }}</th>
            <td>{{ $booking->tenant->name }}</td>
        </tr>
        <tr>
            <th>{{ __('Property') }}</th>
            <td>{{ $booking->property->title }}</td>
        </tr>
        <tr>
            <th>{{ __('Booking date') }}</th>
            <td>{{ $booking->booking_date->format('Y-m-d') }}</td>
        </tr>
        <tr>
            <th>{{ __('Rental period') }}</th>
            <td>{{ __(ucfirst($booking->rental_period)) }}</td>
        </tr>
        <tr>
            <th>{{ __('Start date') }}</th>
            <td>{{ $booking->start_date->format('Y-m-d') }}</td>
        </tr>
        <tr>
            <th>{{ __('End date') }}</th>
            <td>{{ $booking->end_date->format('Y-m-d') }}</td>
        </tr>
        <tr>
            <th>{{ __('Promotion') }}</th>
            <td>
                @if($booking->promotion)
                    {{ $booking->promotion->title }} ({{ $booking->promotion->discount_percentage }}%)
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th>{{ __('Status') }}</th>
            <td>{{ __($booking->status) }}</td>
        </tr>
        <tr>
            <th>{{ __('Total') }}</th>
            <td>${{ number_format($booking->total_price, 2) }}</td>
        </tr>
    </table>
</div>

<div class="panel-heading">
    <h2>{{ __('Services') }}</h2>
</div>

<div class="table-scroll">
    <table class="data-table">
        <thead>
            <tr>
                <th>{{ __('Service') }}</th>
                <th>{{ __('Price') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($booking->services as $service)
            <tr>
                <td>{{ $service->name }}</td>
                <td>${{ number_format($service->pivot->unit_price, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="2">{{ __('No records found.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection