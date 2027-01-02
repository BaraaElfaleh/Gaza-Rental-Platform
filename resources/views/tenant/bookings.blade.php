@extends('layouts.dashboard')
@section('title', __('My bookings').' | Aqar')
@section('page_name', __('My bookings'))

@section('page')
@php
$workspace = 'Tenant';
$roleLabel = 'Tenant';
$navigation = [['label'=>'Overview','url'=>'/tenant','icon'=>'▦'], ['label'=>'My bookings','url'=>'/tenant/bookings','icon'=>'▣'], ['label'=>'Payments','url'=>'/tenant/payments','icon'=>'＄'], ['label'=>'Saved properties','url'=>'/tenant/favorites','icon'=>'♡'], ['label'=>'My reviews','url'=>'/tenant/reviews','icon'=>'☆'], ['label'=>'Profile','url'=>'/tenant/profile','icon'=>'♙']];
@endphp

<div class="panel">
    <div class="panel-heading">
        <h2>{{ __('My bookings') }}</h2>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Property') }}</th>
                    <th>{{ __('Start date') }}</th>
                    <th>{{ __('End date') }}</th>
                    <th>{{ __('Total') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>
                        <td>{{ $booking->property->title }}</td>
                        <td>{{ $booking->start_date->format('Y-m-d') }}</td>
                        <td>{{ $booking->end_date->format('Y-m-d') }}</td>
                        <td>${{ number_format($booking->total_price, 2) }}</td>
                        <td>{{ __($booking->status) }}</td>
                        <td><a class="btn btn-outline btn-sm" href="/tenant/booking/{{ $booking->id }}">{{ __('View') }}</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">{{ __('You have no bookings yet.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $bookings->links() }}
</div>
@endsection