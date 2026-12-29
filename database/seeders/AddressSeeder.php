<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\City;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        $addresses = [
            'GZ' => [['الرمال', 'شارع عمر المختار'], ['تل الهوا', 'الشارع الرئيسي']],
            'NG' => [['جباليا', 'الشارع العام']],
            'DB' => [['البلد', 'شارع البحر']],
            'KY' => [['وسط البلد', 'شارع جلال']],
            'RF' => [['تل السلطان', 'الشارع الرئيسي']],
        ];

        foreach ($addresses as $code => $items) {
            $city = City::where('code', $code)->firstOrFail();

            foreach ($items as [$district, $street]) {
                Address::firstOrCreate([
                    'city_id' => $city->id,
                    'district' => $district,
                    'street' => $street,
                ]);
            }
        }
    }
}
