<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // حجوزاتي
    public function index()
    {
        // بس حجوزات المستأجر اللي مسجل دخول
        $bookings = Booking::with('property')
            ->where('tenant_id', auth()->id())
            ->orderBy('id', 'desc') // id الحجز
            ->paginate(10);

        return view('tenant.bookings', compact('bookings'));
    }

    // تفاصيل حجز واحد
    public function show($id)
    {
        // إذا الحجز مش إلي بيطلع 404
        $booking = Booking::with('property', 'services', 'promotion', 'payments')
            ->where('tenant_id', auth()->id())
            ->findOrFail($id);

        return view('tenant.booking-show', compact('booking'));
    }

    // صفحة نموذج الحجز
    public function create($id)
    {
        // العقار لازم يكون متاح
        $property = Property::with('prices')->where('status', 'available')->findOrFail($id);

        // الأسعار العادية (يومي / شهري / سنوي)
        $prices = $property->prices->where('season_type', 'regular');

        // خدمات العقار المتاحة
        $services = $this->availableServices($property);

        // العرض الشغال اليوم (إذا في)
        $promotion = $this->activePromotion($property);

        return view('tenant.bookings.create', compact('property', 'prices', 'services', 'promotion'));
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
            'services' => 'nullable|array',
            'services.*' => 'integer',
            'payment_method' => 'required|in:cash,bank_transfer',
        ], [], [
            'rental_period' => __('Rental period'),
            'start_date' => __('Start date'),
            'units' => __('Number of periods'),
            'payment_method' => __('Payment method'),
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

        // الخدمات المختارة (بس من خدمات هاد العقار المتاحة)
        $services = $this->availableServices($property)->whereIn('id', $request->get('services', []));

        // العرض الشغال اليوم
        $promotion = $this->activePromotion($property);

        // السعر الكلي = الإيجار بعد الخصم + الخدمات
        $rent = $price->price * $units;
        $discount = $promotion ? $rent * $promotion->discount_percentage / 100 : 0;
        $total = $rent - $discount + $services->sum('pivot.price');

        // الحجز وخدماته بينحفظوا مع بعض أو ولا إشي
        $isSaved = DB::transaction(function () use ($request, $property, $promotion, $services, $start, $end, $total) {
            // قفل العقار عشان ما يحجز اتنين بنفس اللحظة
            Property::whereKey($property->id)->lockForUpdate()->first();

            // تضارب مع حجز تاني؟
            if (Booking::overlapping($property->id, $start, $end)->exists()) {
                return false;
            }

            $booking = new Booking();
            $booking->tenant_id = auth()->id();
            $booking->property_id = $property->id;
            $booking->promotion_id = $promotion?->id;
            $booking->booking_date = now();
            $booking->rental_period = $request->get('rental_period');
            $booking->start_date = $start;
            $booking->end_date = $end;
            $booking->total_price = $total;
            $booking->status = 'pending';
            $booking->save();

            // الجدول الوسيط booking_services
            foreach ($services as $service) {
                $booking->services()->attach($service->id, ['unit_price' => $service->pivot->price]);
            }

            // دفعة بانتظار تأكيد الأدمن
            $payment = new Payment();
            $payment->booking_id = $booking->id;
            $payment->amount = $total;
            $payment->payment_method = $request->get('payment_method');
            $payment->status = 'pending';
            $payment->save();

            return true;
        });

        if (! $isSaved) {
            return response()->json(['icon' => 'error', 'title' => __('This property is already booked in these dates.')], 400);
        }

        return response()->json(['icon' => 'success', 'title' => __('Saved successfully.')], 201);
    }

    // العرض الشغال اليوم (إذا في أكتر من واحد بناخد الأكبر)
    private function activePromotion(Property $property)
    {
        return $property->promotions()
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->orderByDesc('discount_percentage')
            ->first();
    }

    // خدمات العقار اللي متاحة وفعالة
    private function availableServices(Property $property)
    {
        return $property->services()
            ->wherePivot('is_available', true)
            ->where('services.status', 1)
            ->get();
    }
}