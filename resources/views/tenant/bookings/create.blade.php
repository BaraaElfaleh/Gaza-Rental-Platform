@extends('layouts.dashboard')
@section('title', __('Book property').' | Aqar')
@section('page_name', __('Book property'))

@section('page')
@php
$workspace = 'Tenant';
$roleLabel = 'Tenant';
$navigation = [['label'=>'Overview','url'=>'/tenant','icon'=>'▦'], ['label'=>'My bookings','url'=>'/tenant/bookings','icon'=>'▣'], ['label'=>'Payments','url'=>'/tenant/payments','icon'=>'＄'], ['label'=>'Saved properties','url'=>'/tenant/favorites','icon'=>'♡'], ['label'=>'My reviews','url'=>'/tenant/reviews','icon'=>'☆'], ['label'=>'Profile','url'=>'/tenant/profile','icon'=>'♙']];
@endphp

<div class="panel">
    <div class="panel-heading">
        <h2>{{ $property->title }}</h2>
        <a class="btn btn-outline" href="/properties/{{ $property->id }}">{{ __('Back') }}</a>
    </div>

    @if ($promotion)
        <p class="status status-success">
            {{ $promotion->title }}: {{ __('Discount on rent') }} {{ (float) $promotion->discount_percentage }}%
        </p>
    @endif

    <form>
        <label>{{ __('Rental period') }}
            <select id="rental_period">
                @foreach ($prices as $price)
                    <option value="{{ $price->rental_period }}">
                        {{ __(ucfirst($price->rental_period)) }} - ${{ number_format($price->price, 2) }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>{{ __('Start date') }}
            <input type="date" id="start_date" min="{{ date('Y-m-d') }}">
        </label>

        <label>{{ __('Number of periods') }}
            <input type="number" id="units" min="1" value="1">
        </label>

        <div style="grid-column:1/-1">
            <h3>{{ __('Services') }}</h3>
            @forelse ($services as $service)
                <label style="display:flex; gap:8px; align-items:center">
                    <input type="checkbox" class="service" value="{{ $service->id }}" style="width:auto">
                    {{ $service->name }} - ${{ number_format($service->pivot->price, 2) }}
                </label>
            @empty
                <p class="muted">{{ __('No services for this property.') }}</p>
            @endforelse
        </div>

        <label>{{ __('Payment method') }}
            <select id="payment_method" onchange="showBankInfo()">
                <option value="cash">{{ __('cash') }}</option>
                <option value="bank_transfer">{{ __('bank_transfer') }}</option>
            </select>
        </label>

        {{-- بتظهر بس لما يختار تحويل بنكي --}}
                <p id="bank_info" class="muted" style="grid-column:1/-1; display:none">
            {{ __('Transfer the amount to this account') }}<br>
            {{ __('Bank name') }}: {{ __('Bank of Palestine') }}<br>
            {{ __('Account holder') }}: {{ __('Aqar Platform') }}<br>
            {{ __('Account number') }}: <b dir="ltr">0000-000000</b>
        </p>

        <div class="form-actions" style="grid-column:1/-1">
            <button type="button" class="btn btn-primary" onclick="performStore()">{{ __('Save') }}</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/crud.js') }}"></script>
<script>
    // إظهار رقم الحساب أو إخفاؤه
        function showBankInfo() {
        let method = document.getElementById('payment_method').value;
        let message = document.getElementById('bank_info');

        if (method === 'bank_transfer') {
            message.style.display = 'block';   // أظهر
        } else {
            message.style.display = 'none';    // أخفي
        }
    }

    function performStore() {
        // أرقام الخدمات المأشر عليها
        let services = [];
        document.querySelectorAll('.service:checked').forEach((box) => services.push(box.value));

        let data = {
            services: services,
            payment_method: document.getElementById('payment_method').value,
            rental_period: document.getElementById('rental_period').value,
            start_date: document.getElementById('start_date').value,
            units: document.getElementById('units').value,
        };
        store('/tenant/properties/{{ $property->id }}/book', data);
    }
</script>
@endpush