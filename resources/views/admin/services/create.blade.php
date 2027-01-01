@extends('admin._layout')
@section('page_name', __('Services'))

@section('panel')
<div class="panel-heading">
    <h2>{{ __('Add service') }}</h2>
</div>

<form>
    <label>{{ __('Name') }}
        <input type="text" id="name">
    </label>

    <label>{{ __('Category') }}
        <input type="text" id="category">
    </label>

    <label>{{ __('Description') }}
        <textarea id="description"></textarea>
    </label>

    <label>{{ __('Status') }}
        <select id="status">
            <option value="1">{{ __('Active') }}</option>
            <option value="0">{{ __('Inactive') }}</option>
        </select>
    </label>

    <div class="form-actions" style="grid-column:1/-1; display:flex; gap:10px">
        <button type="button" class="btn btn-primary" onclick="performStore()">{{ __('Save') }}</button>
        <a class="btn btn-outline" href="{{ route('admin.services.index') }}">{{ __('Cancel') }}</a>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/crud.js') }}"></script>
<script>
    function performStore() {
        let data = {
            name: document.getElementById('name').value,
            category: document.getElementById('category').value,
            description: document.getElementById('description').value,
            status: document.getElementById('status').value,
        };
        store('{{ route('admin.services.store') }}', data);
    }
</script>
@endpush