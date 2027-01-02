@extends('layouts.dashboard')
@section('title', __('Payments').' | Aqar')
@section('page_name', __('Payments'))

@section('page')
@php
$workspace = 'Tenant';
$roleLabel = 'Tenant';
$navigation = [['label'=>'Overview','url'=>'/tenant','icon'=>'▦'], ['label'=>'My bookings','url'=>'/tenant/bookings','icon'=>'▣'], ['label'=>'Payments','url'=>'/tenant/payments','icon'=>'＄'], ['label'=>'Saved properties','url'=>'/tenant/favorites','icon'=>'♡'], ['label'=>'My reviews','url'=>'/tenant/reviews','icon'=>'☆'], ['label'=>'Profile','url'=>'/tenant/profile','icon'=>'♙']];
@endphp

<div class="panel">
    <div class="panel-heading">
        <h2>{{ __('Payments') }}</h2>
    </div>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Property') }}</th>
                    <th>{{ __('Amount') }}</th>
                    <th>{{ __('Payment method') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Paid at') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>{{ $payment->id }}</td>
                        <td>{{ $payment->booking->property->title }}</td>
                        <td>${{ number_format($payment->amount, 2) }}</td>
                        <td>{{ __($payment->payment_method) }}</td>
                        <td>{{ __($payment->status) }}</td>
                        <td>
                            @if ($payment->paid_at)
                                {{ $payment->paid_at->format('Y-m-d') }}
                            @else
                                -
                            @endif
                        </td>
                        <td><a class="btn btn-outline btn-sm" href="/tenant/booking/{{ $payment->booking_id }}">{{ __('Booking details') }}</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">{{ __('You have no payments yet.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $payments->links() }}
</div>
@endsection