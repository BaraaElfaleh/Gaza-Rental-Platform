<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Payment};

class PaymentController extends Controller
{
    // دفعاتي
    public function index()
    {
        // أرقام حجوزاتي
        $bookingIds = Booking::where('tenant_id', auth()->id())->pluck('id'); // استخرج 

        // الدفعات اللي على هاي الحجوزات
        $payments = Payment::with('booking.property')
            ->whereIn('booking_id', $bookingIds)
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('tenant.payments', compact('payments'));
    }
}