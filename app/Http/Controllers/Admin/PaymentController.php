<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // جدول الدفعات
    public function index()
    {
        $payments = Payment::with('booking.tenant')->orderBy('id', 'desc')->paginate(5);

        return response()->view('admin.payments.index', compact('payments'));
    }

    // تفاصيل دفعة
    public function show($id)
    {
        $payment = Payment::with('booking.tenant', 'booking.property')->findOrFail($id);

        return response()->view('admin.payments.show', compact('payment'));
    }

    // صفحة تعديل الحالة
    public function edit($id)
    {
        $payment = Payment::findOrFail($id);

        return response()->view('admin.payments.edit', compact('payment'));
    }

    // تغيير الحالة، وتاريخ الدفع بيتحدد لحاله
    public function update(Request $request, $id)
    {
        $validator = validator($request->all(), [
            'status' => 'required|in:pending,paid,failed,refunded',
        ]);

        if ($validator->fails()) {
            return response()->json(['icon' => 'error', 'title' => $validator->errors()->first()], 400);
        }

        $payment = Payment::with('booking')->findOrFail($id);
        $booking = $payment->booking;
        $status = $request->get('status');

        // إذا ما تغيّرت الحالة، ما منلمس إشي
        if ($status === $payment->status) {
            return response()->json(['redirect' => route('admin.payments.index')]);
        }

        // المسترجعة نهائية
        if ($payment->status === 'refunded') {
            return response()->json([
                'icon' => 'error',
                'title' => __('A refunded payment cannot be changed.'),
            ], 400);
        }

        // الاسترجاع: بس لدفعة مدفوعة وحجزها ملغي
        if ($status === 'refunded' && ($payment->status !== 'paid' || $booking->status !== 'cancelled')) {
            return response()->json([
                'icon' => 'error',
                'title' => __('Only a paid payment of a cancelled booking can be refunded.'),
            ], 400);
        }

        // الحجز الملغي ما بتغيّر دفعته إلا للاسترجاع
        if ($booking->status === 'cancelled' && $status !== 'refunded') {
            return response()->json([
                'icon' => 'error',
                'title' => __('This booking is cancelled. Reactivate it first.'),
            ], 400);
        }

        // يا بينحفظ الاثنين، يا ولا واحد
        DB::transaction(function () use ($payment, $booking, $status) {
            $payment->status = $status;
            // المسترجعة بتحتفظ بتاريخ الدفع كسجل
           if ($status === 'paid' || $status === 'refunded') {

    // إذا في تاريخ قديم، خليه زي ما هو
    if ($payment->paid_at === null) {
        $payment->paid_at = now();   // فش تاريخ؟ حط وقت هلقيت
        }

    } else {
        $payment->paid_at = null;        // امسح التاريخ
    }
            $payment->save();

            // الحجز بيتبع الدفع: مدفوع = مؤكد، غير هيك = قيد الانتظار
            if ($booking->status !== 'cancelled') {
                $isPaid = $booking->payments()->where('status', 'paid')->exists();
                $booking->status = $isPaid ? 'confirmed' : 'pending';
                $booking->save();
            }
        });

        return response()->json(['redirect' => route('admin.payments.index')]);
    }
}