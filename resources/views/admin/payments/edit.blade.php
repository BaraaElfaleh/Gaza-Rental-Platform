@extends('admin._layout')
@section('page_name', __('Payments'))

@section('panel')
<div class="panel-heading">
    <h2>{{ __('Edit payment') }}</h2>
</div>

<form>
    <label>{{ __('Status') }}
        <select id="status">
            <option value="pending" @selected($payment->status === 'pending')>{{ __('pending') }}</option>
            <option value="paid" @selected($payment->status === 'paid')>{{ __('paid') }}</option>
            <option value="failed" @selected($payment->status === 'failed')>{{ __('failed') }}</option>
            <option value="refunded" @selected($payment->status === 'refunded')>{{ __('refunded') }}</option>
        </select>
    </label>

    <div class="form-actions" style="grid-column:1/-1; display:flex; gap:10px">
        <button type="button" class="btn btn-primary" onclick="performUpdate()">{{ __('Save') }}</button>
        <a class="btn btn-outline" href="{{ route('admin.payments.index') }}">{{ __('Cancel') }}</a>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/crud.js') }}"></script>
<script>
    function performUpdate() {
        let data = {
            status: document.getElementById('status').value,
        };
        updateRoute('{{ route('admin.payments.update', $payment->id) }}', data);
    }
</script>
@endpush