@extends('admin._layout')
@section('page_name', __('Payments'))

@section('panel')
<div class="panel-heading">
    <h2>{{ __('Payment details') }}</h2>
    <a class="btn btn-outline" href="{{ route('admin.payments.index') }}">{{ __('Back') }}</a>
</div>

<div class="table-scroll">
    <table class="data-table">
        <tr>
            <th>{{ __('Booking') }}</th>
            <td>{{ '#' . $payment->booking_id }}</td>
        </tr>
        <tr>
            <th>{{ __('Tenant') }}</th>
            <td>{{ $payment->booking->tenant->name }}</td>
        </tr>
        <tr>
            <th>{{ __('Property') }}</th>
            <td>{{ $payment->booking->property->title }}</td>
        </tr>
        <tr>
            <th>{{ __('Amount') }}</th>
            <td>{{ '$' . number_format($payment->amount, 2) }}</td>
        </tr>
        <tr>
            <th>{{ __('Payment method') }}</th>
            <td>{{ __($payment->payment_method) }}</td>
        </tr>
        <tr>
            <th>{{ __('Status') }}</th>
            <td>{{ __($payment->status) }}</td>
        </tr>
        <tr>
            <th>{{ __('Paid at') }}</th>
            <td>{{ $payment->paid_at?->format('Y-m-d H:i') ?? '-' }}</td>
        </tr>
    </table>
</div>
@endsection