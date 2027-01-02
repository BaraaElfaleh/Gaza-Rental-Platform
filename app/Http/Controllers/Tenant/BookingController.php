<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    // صفحة نموذج الحجز
    public function create($id)
    {
        // العقار لازم يكون متاح
        $property = Property::with('prices')->where('status', 'available')->findOrFail($id);

        // الأسعار العادية (يومي / شهري / سنوي)
        $prices = $property->prices->where('season_type', 'regular');

        return view('tenant.bookings.create', compact('property', 'prices'));
    }

    // حفظ الحجز
    public function store(Request $request, $id)
    {
        $property = Property::with('prices')->where('status', 'available')->findOrFail($id);

        // التحقق من البيانات
        $validator = validator($request->all(), [
            'rental_period' => 'required|in:daily,monthly,yearly',
            'start_date' => 'required|date|after_or_equal:today',
            'units' => 'required|integer|min:1|max:365',
        ], [], [
            'rental_period' => __('Rental period'),
            'start_date' => __('Start date'),
            'units' => __('Number of periods'),
        ]);

        if ($validator->fails()) {
            return response()->json(['icon' => 'error', 'title' => $validator->errors()->first()], 400);
        }

        // سعر المدة اللي اختارها
        $price = $property->prices
            ->where('season_type', 'regular')
            ->where('rental_period', $request->get('rental_period'))
            ->first();

        if (! $price) {
            return response()->json(['icon' => 'error', 'title' => __('This rental period is not available.')], 400);
        }

        // حساب تاريخ النهاية
        $units = (int) $request->get('units');
        $start = Carbon::parse($request->get('start_date'));

        $end = match ($request->get('rental_period')) {
            'daily' => $start->copy()->addDays($units),
            'monthly' => $start->copy()->addMonthsNoOverflow($units),
            'yearly' => $start->copy()->addYearsNoOverflow($units),
        };

        $booking = new Booking();
        $booking->tenant_id = auth()->id();
        $booking->property_id = $property->id;
        $booking->booking_date = now();
        $booking->rental_period = $request->get('rental_period');
        $booking->start_date = $start;
        $booking->end_date = $end;
        $booking->total_price = $price->price * $units;
        $booking->status = 'pending';
        $isSaved = $booking->save();

        return response()->json([
            'icon' => $isSaved ? 'success' : 'error',
            'title' => $isSaved ? __('Saved successfully.') : __('Something went wrong.'),
        ], $isSaved ? 201 : 400);
    }
}