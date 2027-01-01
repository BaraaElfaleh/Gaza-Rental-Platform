<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\Service;

class ServiceController extends Controller
{
    // عرض جدول الخدمات
    public function index()
    {
        $services = Service::orderBy('id', 'desc')->paginate(5);

        return response()->view('admin.services.index', compact('services'));
    }

    // صفحة الإضافة
    public function create()
    {
        return response()->view('admin.services.create');
    }

    // حفظ خدمة جديدة
    public function store(Request $request)
    {
        $validator = validator($request->all(), [
            'name' => 'required|string|min:3|max:100|unique:services,name',
            'category' => 'required|string|max:80',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json(['icon' => 'error', 'title' => $validator->errors()->first()], 400);
        }

        $service = new Service();
        $service->name = $request->get('name');
        $service->category = $request->get('category');
        $service->description = $request->get('description');
        $service->status = $request->get('status');
        $isSaved = $service->save();

        return response()->json([
            'icon' => $isSaved ? 'success' : 'error',
            'title' => $isSaved ? __('Saved successfully.') : __('Something went wrong.'),
        ], $isSaved ? 201 : 400);
    }

    // صفحة العرض
    public function show($id)
    {
        $service = Service::findOrFail($id);

        return response()->view('admin.services.show', compact('service'));
    }

    // صفحة التعديل
    public function edit($id)
    {
        $service = Service::findOrFail($id);

        return response()->view('admin.services.edit', compact('service'));
    }

    // حفظ التعديل
    public function update(Request $request, $id)
    {
        $validator = validator($request->all(), [
            'name' => 'required|string|min:3|max:100|unique:services,name,' . $id,
            'category' => 'required|string|max:80',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json(['icon' => 'error', 'title' => $validator->errors()->first()], 400);
        }

        $service = Service::findOrFail($id);
        $service->name = $request->get('name');
        $service->category = $request->get('category');
        $service->description = $request->get('description');
        $service->status = $request->get('status');
        $isSaved = $service->save();

        if (! $isSaved) {
            return response()->json(['icon' => 'error', 'title' => __('Something went wrong.')], 400);
        }

        return response()->json(['redirect' => route('admin.services.index')]);
    }

    // حذف خدمة
    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        if ($service->bookings()->exists()) {
            return response()->json([
                'icon' => 'error',
                'title' => __('This service is used in bookings and cannot be deleted.'),
            ], 400);
        }

        $service->delete();

        return response()->json(['icon' => 'success', 'title' => __('Deleted successfully.')]);
    }
}