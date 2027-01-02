<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $status = $request->get('status');
        
        // تفعيل حجز ملغي: لازم الفترة تكون لسا فاضية
        if ($booking->status === 'cancelled' && $status !== 'cancelled'
            && Booking::overlapping($booking->property_id, $booking->start_date, $booking->end_date)->exists()) {
            return response()->json([
                'icon' => 'error',
                'title' => __('This property is already booked in these dates.'),
            ], 400);
        }
        
        // الحجز اللي استرجع مصاريه ما برجع يتفعّل
        if ($status !== 'cancelled' && $booking->payments()->where('status', 'refunded')->exists()) {
            return response()->json([
                'icon' => 'error',
                'title' => __('This booking was refunded and cannot be reactivated.'),
            ], 400);
        }

        // حجز مدفوع ما برجع قيد الانتظار
        if ($status === 'pending' && $booking->payments()->where('status', 'paid')->exists()) {
            return response()->json([
                'icon' => 'error',
                'title' => __('This booking is paid. Change the payment status first.'),
            ], 400);
        }

        DB::transaction(function () use ($booking, $status) {
            $wasCancelled = $booking->status === 'cancelled';
            $booking->status = $status;
            $booking->save();

            // إلغاء الحجز بيفشّل الدفعات المعلقة
            if ($status === 'cancelled') {
                $booking->payments()->where('status', 'pending')->update(['status' => 'failed']);
            } elseif ($wasCancelled) {
                // إرجاع الحجز بيرجّع دفعاته الفاشلة للانتظار
                $booking->payments()->where('status', 'failed')->update(['status' => 'pending']);
            }
        });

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