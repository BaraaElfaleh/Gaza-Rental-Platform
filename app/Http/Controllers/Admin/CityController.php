<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\BusinessException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CityController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();

        $items = City::withCount('addresses')
            ->when($search, fn ($q) => $q->where(fn ($q) => $q->where('city_name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%")))
            ->orderBy('city_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.cities.index', compact('items', 'search'));
    }

    public function create(): View
    {
        return view('admin.cities.form', ['item' => new City]);
    }

    public function store(CityRequest $request): RedirectResponse
    {
        City::create($request->validated());

        return redirect()->route('admin.cities.index')->with('success', __('Saved successfully.'));
    }

    public function edit(City $city): View
    {
        return view('admin.cities.form', ['item' => $city]);
    }

    public function update(CityRequest $request, City $city): RedirectResponse
    {
        $city->update($request->validated());

        return redirect()->route('admin.cities.index')->with('success', __('Saved successfully.'));
    }

    public function destroy(City $city): RedirectResponse
    {
        if ($city->addresses()->exists()) {
            throw new BusinessException(__('This city has areas and cannot be deleted.'));
        }

        $city->delete();

        return back()->with('success', __('Deleted successfully.'));
    }
}
