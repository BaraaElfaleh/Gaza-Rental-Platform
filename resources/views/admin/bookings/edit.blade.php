@extends('admin._layout')
@section('page_name', __('Bookings'))

@section('panel')
<div class="panel-heading">
    <h2>{{ __('Edit booking') }}</h2>
</div>

<form>
    <label>{{ __('Status') }}
        <select id="status">
            <option value="pending" @selected($booking->status === 'pending')>{{ __('pending') }}</option>
            <option value="confirmed" @selected($booking->status === 'confirmed')>{{ __('confirmed') }}</option>
            <option value="cancelled" @selected($booking->status === 'cancelled')>{{ __('cancelled') }}</option>
        </select>
    </label>

    <div class="form-actions" style="grid-column:1/-1; display:flex; gap:10px">
        <button type="button" class="btn btn-primary" onclick="performUpdate()">{{ __('Save') }}</button>
        <a class="btn btn-outline" href="{{ route('admin.bookings.index') }}">{{ __('Cancel') }}</a>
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
        updateRoute('{{ route('admin.bookings.update', $booking->id) }}', data);
    }
</script>
@endpush