<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\{Booking, Review};

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        // only finished, confirmed bookings can be reviewed
        $bookings = Booking::where('status', 'confirmed')
            ->whereDate('end_date', '<', today())
            ->get();

        foreach ($bookings as $booking) {
            $review = Review::firstOrNew(['booking_id' => $booking->id]);

            // forceFill because 'tenant_id' and 'landlord_reply' are not mass assignable
            $review->forceFill([
                'booking_id' => $booking->id,
                'tenant_id' => $booking->tenant_id,
                'rating_star' => 5,
                'comment' => 'العقار نظيف ومطابق للوصف.',
                'landlord_reply' => 'شكرًا إلك، أهلًا وسهلًا.',
            ])->save();
        }
    }
}
