<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\Service;
use Illuminate\Database\Seeder;

class PropertyServiceSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        // العقار => [الخدمة => السعر]
        $data = [
            'شقة مفروشة في الرمال' => ['تنظيف' => 30, 'إنترنت' => 50],
            'استوديو قريب من الجامعة' => ['تنظيف' => 30, 'تعبئة مياه' => 15],
            'فيلا مع حديقة' => ['تنظيف' => 80, 'طاقة شمسية' => 100],
        ];

        foreach ($data as $title => $services) {
            $property = Property::where('title', $title)->firstOrFail();

            $pivot = [];
            foreach ($services as $name => $price) {
                $service = Service::where('name', $name)->firstOrFail();
                $pivot[$service->id] = ['price' => $price, 'is_available' => true];
            }

            $property->services()->syncWithoutDetaching($pivot);
        }
    }
}