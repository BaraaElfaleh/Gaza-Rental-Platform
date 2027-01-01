@extends('admin._layout')
@section('page_name', __('Services'))

@section('panel')
<div class="panel-heading">
    <h2>{{ __('Edit service') }}</h2>
</div>

<form>
    <label>{{ __('Name') }}
        <input type="text" id="name" value="{{ $service->name }}">
    </label>

    <label>{{ __('Category') }}
        <input type="text" id="category" value="{{ $service->category }}">
    </label>

    <label>{{ __('Description') }}
        <textarea id="description">{{ $service->description }}</textarea>
    </label>

    <label>{{ __('Status') }}
        <select id="status">
            <option value="1" @selected($service->status)>{{ __('Active') }}</option>
            <option value="0" @selected(!$service->status)>{{ __('Inactive') }}</option>
        </select>
    </label>

    <div class="form-actions" style="grid-column:1/-1; display:flex; gap:10px">
        <button type="button" class="btn btn-primary" onclick="performUpdate()">{{ __('Save') }}</button>
        <a class="btn btn-outline" href="{{ route('admin.services.index') }}">{{ __('Cancel') }}</a>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/crud.js') }}"></script>
<script>
    function performUpdate() {
        let data = {
            name: document.getElementById('name').value,
            category: document.getElementById('category').value,
            description: document.getElementById('description').value,
            status: document.getElementById('status').value,
        };
        updateRoute('{{ route('admin.services.update', $service->id) }}', data);
    }
</script>
@endpush