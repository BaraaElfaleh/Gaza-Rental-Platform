<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // جدول الحجوزات
    public function index()
    {
        $bookings = Booking::with('tenant', 'property')->orderBy('id', 'desc')->paginate(5);

        return response()->view('admin.bookings.index', compact('bookings'));
    }

    // تفاصيل حجز مع خدماته
    public function show($id)
    {
        $booking = Booking::with('tenant', 'property', 'services', 'promotion')->findOrFail($id);

        return response()->view('admin.bookings.show', compact('booking'));
    }

    // صفحة تعديل الحالة
    public function edit($id)
    {
        $booking = Booking::findOrFail($id);

        return response()->view('admin.bookings.edit', compact('booking'));
    }

    // الأدمن بيغيّر الحالة فقط
    public function update(Request $request, $id)
    {
        $validator = validator($request->all(), [
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json(['icon' => 'error', 'title' => $validator->errors()->first()], 400);
        }

        $booking = Booking::findOrFail($id);
        $booking->status = $request->get('status');
        $isSaved = $booking->save();

        if (! $isSaved) {
            return response()->json(['icon' => 'error', 'title' => __('Something went wrong.')], 400);
        }

        return response()->json(['redirect' => route('admin.bookings.index')]);
    }

    // الحجز اللي عليه دفعات ما بنحذف
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->payments()->exists()) {
            return response()->json([
                'icon' => 'error',
                'title' => __('This booking has payments and cannot be deleted.'),
            ], 400);
        }

        $booking->delete();

        return response()->json(['icon' => 'success', 'title' => __('Deleted successfully.')]);
    }
}