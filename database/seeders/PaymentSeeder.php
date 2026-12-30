<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        foreach (Booking::all() as $booking) {
            // payment status follows the booking status
            $status = match ($booking->status) {
                'confirmed' => 'paid',
                'cancelled' => 'failed',
                default => 'pending',
            };

            $payment = Payment::firstOrNew(['booking_id' => $booking->id]);

            // forceFill because 'status' and 'paid_at' are not mass assignable
            $payment->forceFill([
                'booking_id' => $booking->id,
                'amount' => $booking->total_price,
                'payment_method' => 'cash',
                'status' => $status,
                'paid_at' => $status === 'paid' ? $booking->booking_date : null,
            ])->save();
        }
    }
}