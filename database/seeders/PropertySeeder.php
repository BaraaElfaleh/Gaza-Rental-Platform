<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $landlord = User::where('email', 'landlord@aqar.test')->firstOrFail();
        $addresses = Address::orderBy('id')->get();

        // title, type, rooms, area, status
        $properties = [
            ['شقة مفروشة في الرمال', 'apartment', 3, 120, 'available'],
            ['استوديو قريب من الجامعة', 'studio', 1, 45, 'available'],
            ['فيلا مع حديقة', 'villa', 6, 350, 'available'],
            ['مكتب تجاري وسط البلد', 'office', 2, 80, 'available'],
            ['شقة عائلية واسعة', 'apartment', 4, 160, 'rented'],
            ['قطعة أرض للإيجار', 'land', 0, 500, 'inactive'],
        ];

        foreach ($properties as $i => [$title, $type, $rooms, $area, $status]) {
            $property = Property::firstOrNew(['title' => $title, 'landlord_id' => $landlord->id]);

            // forceFill because 'status' and 'landlord_id' are not mass assignable
            $property->forceFill([
                'description' => $title.' - بيانات تجريبية.',
                'property_type' => $type,
                'rooms_count' => $rooms,
                'area_sqm' => $area,
                'status' => $status,
                'address_id' => $addresses[$i % $addresses->count()]->id,
                'landlord_id' => $landlord->id,
            ])->save();
        }
    }
}
