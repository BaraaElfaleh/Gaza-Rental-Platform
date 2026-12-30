<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SliderRequest;
use App\Models\Slider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SliderController extends Controller
{
    public function index(): View
    {
        return view('admin.sliders.index', ['items' => Slider::latest('id')->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.sliders.form', ['item' => new Slider]);
    }

    public function store(SliderRequest $request): RedirectResponse
    {
        return $this->save($request, new Slider);
    }

    public function edit(Slider $slider): View
    {
        return view('admin.sliders.form', ['item' => $slider]);
    }

    public function update(SliderRequest $request, Slider $slider): RedirectResponse
    {
        return $this->save($request, $slider);
    }

    public function destroy(Slider $slider): RedirectResponse
    {
        $this->deleteImage($slider->image);
        $slider->delete();

        return back()->with('success', __('Deleted successfully.'));
    }

    private function save(SliderRequest $request, Slider $slider): RedirectResponse
    {
        $data = $request->safe()->only(['title', 'description']);
        $old = $slider->image;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('sliders', config('filesystems.uploads'));
            abort_if($path === false, 500);
            $data['image'] = $path;
        }

        $slider->fill($data)->save();

        // Remove the replaced file only after the new one is saved
        if (isset($data['image'])) {
            $this->deleteImage($old);
        }

        return redirect()->route('admin.sliders.index')->with('success', __('Saved successfully.'));
    }

    private function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk(config('filesystems.uploads'))->delete($path);
        }
    }
}
