<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            'GZ' => 'غزة',
            'NG' => 'شمال غزة',
            'DB' => 'دير البلح',
            'KY' => 'خان يونس',
            'RF' => 'رفح',
        ];

        foreach ($cities as $code => $name) {
            City::updateOrCreate(['code' => $code], ['city_name' => $name]);
        }
    }
}
