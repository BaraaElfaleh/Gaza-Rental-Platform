@extends('admin._layout')
@section('page_name', __('Payments'))

@section('panel')
<div class="panel-heading">
    <h2>{{ __('Payments list') }}</h2>
</div>

<div class="table-scroll">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('Booking') }}</th>
                <th>{{ __('Tenant') }}</th>
                <th>{{ __('Amount') }}</th>
                <th>{{ __('Payment method') }}</th>
                <th>{{ __('Status') }}</th>
                <th>{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            <tr>
                <td>{{ $payments->firstItem() + $loop->index }}</td>
                <td><a href="{{ route('admin.bookings.show', $payment->booking_id) }}">#{{ $payment->booking_id }}</a></td>
                <td>{{ $payment->booking->tenant->name }}</td>
                <td>${{ number_format($payment->amount, 2) }}</td>
                <td>{{ __($payment->payment_method) }}</td>
                <td>{{ __($payment->status) }}</td>
                <td>
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.payments.show', $payment->id) }}">{{ __('View') }}</a>
                    <a class="btn btn-outline btn-sm" href="{{ route('admin.payments.edit', $payment->id) }}">{{ __('Edit') }}</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="7">{{ __('No records found.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $payments->links('pagination::simple-default') }}
@endsection