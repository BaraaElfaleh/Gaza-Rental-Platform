@extends('layouts.dashboard')
@section('title', __('Booking details').' | Aqar')
@section('page_name', __('Booking details'))

@section('page')
@php
$workspace = 'Tenant';
$roleLabel = 'Tenant';
$navigation = [['label'=>'Overview','url'=>'/tenant','icon'=>'▦'], ['label'=>'My bookings','url'=>'/tenant/bookings','icon'=>'▣'], ['label'=>'Payments','url'=>'/tenant/payments','icon'=>'＄'], ['label'=>'Saved properties','url'=>'/tenant/favorites','icon'=>'♡'], ['label'=>'My reviews','url'=>'/tenant/reviews','icon'=>'☆'], ['label'=>'Profile','url'=>'/tenant/profile','icon'=>'♙']];
@endphp

<div class="panel">
    <div class="panel-heading">
        <h2>{{ __('Booking details') }} #{{ $booking->id }}</h2>
        <a class="btn btn-outline" href="/tenant/bookings">{{ __('Back') }}</a>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <tr>
                <th>{{ __('Property') }}</th>
                <td>{{ $booking->property->title }}</td>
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
                <th>{{ __('Services') }}</th>
                <td>
                    @forelse ($booking->services as $service)
                        {{ $service->name }} - ${{ number_format($service->pivot->unit_price, 2) }}<br>
                    @empty
                        -
                    @endforelse
                </td>
            </tr>
            <tr>
                <th>{{ __('Promotion') }}</th>
                <td>
                    @if ($booking->promotion)
                        {{ $booking->promotion->title }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <th>{{ __('Total') }}</th>
                <td>${{ number_format($booking->total_price, 2) }}</td>
            </tr>
            <tr>
                <th>{{ __('Status') }}</th>
                <td>{{ __($booking->status) }}</td>
            </tr>
            @foreach ($booking->payments as $payment)
                <tr>
                    <th>{{ __('Payment') }}</th>
                    <td>
                        ${{ number_format($payment->amount, 2) }} -
                        {{ __($payment->payment_method) }} -
                        {{ __($payment->status) }}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection