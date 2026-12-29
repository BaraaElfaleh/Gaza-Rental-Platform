<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\BusinessException;
use App\Http\Controllers\Controller;
use App\Http\Requests\AddressRequest;
use App\Models\Address;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();

        $items = Address::with('city')
            ->when($search, fn ($q) => $q->where(fn ($q) => $q->where('district', 'like', "%{$search}%")->orWhere('street', 'like', "%{$search}%")))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.addresses.index', compact('items', 'search'));
    }

    public function create(): View
    {
        return view('admin.addresses.form', ['item' => new Address, 'cities' => City::orderBy('city_name')->get()]);
    }

    public function store(AddressRequest $request): RedirectResponse
    {
        Address::create($request->validated());

        return redirect()->route('admin.addresses.index')->with('success', __('Saved successfully.'));
    }

    public function edit(Address $address): View
    {
        return view('admin.addresses.form', ['item' => $address, 'cities' => City::orderBy('city_name')->get()]);
    }

    public function update(AddressRequest $request, Address $address): RedirectResponse
    {
        $address->update($request->validated());

        return redirect()->route('admin.addresses.index')->with('success', __('Saved successfully.'));
    }

    public function destroy(Address $address): RedirectResponse
    {
        if (DB::table('properties')->where('address_id', $address->id)->exists()) {
            throw new BusinessException(__('This address is used by a property and cannot be deleted.'));
        }

        $address->delete();

        return back()->with('success', __('Deleted successfully.'));
    }
}
