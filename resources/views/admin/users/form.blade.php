@extends('admin._layout')
@section('title', __('Users').' | Aqar')
@section('page_name', __('Users'))
@section('panel')
<form method="POST" action="{{ route('admin.users.update', $item) }}">
@csrf @method('PUT')
<p>{{ $item->email }}</p>
<label>{{ __('Name') }}<input name="name" value="{{ old('name', $item->name) }}" required></label>
<label>{{ __('Phone number') }}<input name="phone" value="{{ old('phone', $item->phone) }}"></label>
<label>{{ __('Role') }}<select name="role">
@foreach(['admin', 'landlord', 'tenant'] as $role)
<option value="{{ $role }}" @selected(old('role', $item->role) === $role)>{{ __($role) }}</option>
@endforeach
</select></label>
<label>{{ __('Status') }}<select name="is_active">
<option value="1" @selected(old('is_active', $item->is_active))>{{ __('Active') }}</option>
<option value="0" @selected(! old('is_active', $item->is_active))>{{ __('Disabled') }}</option>
</select></label>
<button class="btn btn-primary">{{ __('Save') }}</button>
<a class="btn btn-outline" href="{{ route('admin.users.index') }}">{{ __('Cancel') }}</a>
</form>
@endsection
