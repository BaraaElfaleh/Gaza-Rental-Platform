<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Property;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) // اذا الشروع على سيرفر حقيقي ما يضيف بيانات وهمية
         {
            return;
        }

        $tenant = User::where('email', 'tenant@aqar.test')->firstOrFail();

        // property, period, units, booked on, start, end, status, promotion?, services
        $bookings = [
            ['شقة مفروشة في الرمال', 'monthly', 1, '2026-10-25', '2026-11-01', '2026-12-01', 'confirmed', false, ['تنظيف' => 30, 'إنترنت' => 50]],
            ['استوديو قريب من الجامعة', 'daily', 5, '2026-12-30', '2027-01-10', '2027-01-15', 'pending', true, ['تنظيف' => 30]],
            ['فيلا مع حديقة', 'yearly', 1, '2026-12-20', '2027-02-01', '2028-02-01', 'cancelled', false, []],
        ];

        foreach ($bookings as [$title, $period, $units, $bookedOn, $start, $end, $status, $usePromotion, $services]) {
            $property = Property::where('title', $title)->firstOrFail();
            $price = $property->prices()->where('rental_period', $period)->firstOrFail()->price;
            $promotion = $usePromotion ? $property->promotions()->first() : null;

            // rent after discount, plus services
            $rent = $price * $units * (1 - ($promotion?->discount_percentage ?? 0) / 100);
            $total = $rent + array_sum($services);

            $booking = Booking::firstOrNew([
                'tenant_id' => $tenant->id,
                'property_id' => $property->id,
                'start_date' => $start,
            ]);

            // forceFill because 'status', 'tenant_id' and 'total_price' are not mass assignable
            $booking->forceFill([
                'tenant_id' => $tenant->id,
                'property_id' => $property->id,
                'promotion_id' => $promotion?->id,
                'booking_date' => $bookedOn,
                'rental_period' => $period,
                'start_date' => $start,
                'end_date' => $end,
                'status' => $status,
                'total_price' => $total,
            ])->save();

            $pivot = [];
            foreach ($services as $name => $unitPrice) {
                $service = Service::where('name', $name)->firstOrFail();
                $pivot[$service->id] = ['unit_price' => $unitPrice];
            }
            // بتربط الحجز بخدماته في جدول الوسيط
            $booking->services()->sync($pivot);
        }
    }
}